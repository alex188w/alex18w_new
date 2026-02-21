<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\Welcome;
use App\Models\Message;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Telegram\Bot\Laravel\Facades\Telegram;

class MessageController extends Controller
{
    // Лучше вынести в .env: OPENWEATHER_CITY, OPENWEATHER_KEY
    private const OPENWEATHER_URL =
        'https://api.openweathermap.org/data/2.5/weather?q=%D0%95%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D0%B1%D1%83%D1%80%D0%B3,RU&units=metric&appid=6c159b3707002416418d81c6dc4553b5&lang=ru';

    /**
     * Получение погоды с таймаутом + кэшем.
     * Возвращает объект (stdClass) или null.
     */
    private function getWeather(): ?object
    {
        $cacheKeyFresh = 'weather_ekb_fresh';
        $cacheKeyLast  = 'weather_ekb_last';

        // 1) если свежий кэш есть — сразу отдаём
        $fresh = Cache::get($cacheKeyFresh);
        if (is_object($fresh)) {
            return $fresh;
        }

        // 2) пытаемся обновить (с короткими таймаутами)
        $weather = $this->fetchWeatherWithCurl();

        if (is_object($weather)) {
            // свежий на 10 минут
            Cache::put($cacheKeyFresh, $weather, 600);
            // последний успешный на 6 часов
            Cache::put($cacheKeyLast, $weather, 21600);
            return $weather;
        }

        // 3) если обновить не смогли — отдаём “последний успешный”
        $last = Cache::get($cacheKeyLast);
        return is_object($last) ? $last : null;
    }

    private function fetchWeatherWithCurl(): ?object
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => self::OPENWEATHER_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HEADER => false,
            CURLOPT_VERBOSE => false,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5, // можно 5, чтобы меньше ложных заглушек
            CURLOPT_NOSIGNAL => 1,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            curl_close($ch);
            return null;
        }

        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        $decoded = json_decode($response);
        return is_object($decoded) ? $decoded : null;
    }

    /**
     * Безопасно получаем статистику посетителей (может быть пусто).
     */
    private function getVisitorCount(): ?object
    {
        $last = DB::table('visitor_counts')->latest('id')->first();
        if (!$last || !isset($last->id) || $last->id <= 1) {
            return null;
        }

        $countId = $last->id - 1;
        return DB::table('visitor_counts')->find($countId);
    }

    public function welcome(Request $request): View|Factory|Application
    {
        $text = '';
        // если используешь — оставь, иначе можно убрать
        $ipAddress = $request->ip();

        $visitorCount = $this->getVisitorCount();
        $data = $this->getWeather();
        $currentTime = time();

        return view('welcome', compact('text'), [
            'visitorCount' => $visitorCount,
            'data' => $data,
            'currentTime' => $currentTime,
        ]);
    }

    public function indexAction($action): View|Factory|Application
    {
        return match ($action) {
            'mail' => view('message'),
            'chat' => view('chat'),
            default => abort(404, 'Invalid action'),
        };
    }

    public function visitors(): View|Factory|Application
    {
        $visitorCount = DB::table('visitor_counts')->orderByDesc('id')->limit(50)->get();
        return view('visitors', ['visitors' => $visitorCount]);
    }

    public function chatQuestions(): View|Factory|Application
    {
        $chatQuestions = DB::table('chat_question')->get();
        return view('questions', ['questions' => $chatQuestions]);
    }

    public function weather(Request $request): View|Factory|Application
    {
        $data = $this->getWeather();
        $currentTime = time();

        return view('weather', [
            'data' => $data,
            'currentTime' => $currentTime,
        ]);
    }

    /**
     * @throws Exception
     */
    public function store(Request $request): RedirectResponse
    {
        $message = new Message();
        $message->name = $request->name;
        $message->phone = $request->phone;
        $message->email = $request->email;
        $message->text_message = $request->text_message;
        $message->save();

        $mailAdr = config('mail.mailAddress');
        Mail::to($mailAdr)->send(new Welcome($message));

        $chatId = config('mail.chatId');
        Telegram::sendMessage([
            'chat_id' => $chatId,
            'parse_mode' => 'html',
            'text' => 'Пришло новое сообщение от пользователя: ' . $message->name . ' телефон: ' . $message->phone
        ]);

        // Эти данные в redirect()->with(...) обычно не нужны (на welcome можно взять заново),
        // но оставлю, только сделаю безопасно.
        $visitorCount = $this->getVisitorCount();
        $data = $this->getWeather();

        return redirect()->route('welcome')->with([
            'text' => 'Сообщение отправлено!',
            'visitorCount' => $visitorCount,
            'data' => $data,
        ]);
    }

    /**
     * @throws Exception
     */
    public function chatStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $token = env('SECRET_TOKEN');

        $answer = 'Ошибка при запросе к OpenAI. Попробуйте позже.';

        if ($request->token === $token) {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ])
                ->connectTimeout(2)
                ->timeout(15)
                ->post('https://api.proxyapi.ru/openai/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'user', 'content' => $validated['question']],
                    ]
                ]);

            if ($response->successful()) {
                $answer = data_get($response->json(), 'choices.0.message.content', $answer);
            }
        }

        $ipAddress = $request->header('X-Forwarded-For') ?? $request->ip();

        DB::table('chat_question')->insert([
            'created_at' => Carbon::now('Asia/Yekaterinburg'),
            'ip' => $ipAddress,
            'question' => $validated['question'],
            'answer' => $answer,
        ]);

        return redirect()->back()->with('answer', $answer);
    }
}
