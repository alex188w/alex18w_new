<!DOCTYPE html>
<html lang="ru">

<head>
    <!-- /Yandex.Metrika counter -->
    <meta charset="utf-8" />
    <title>Alex18w</title>
    <link rel="shortcut icon" href="{{ asset('img/LogoA.JPG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="./css2/style.css" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="./css2/style2.css" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="./css2/style3.css" rel="stylesheet" type="text/css" id="theme-opt" /> -->
    <link href="{{ asset('css2/style.css') }}" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="{{ asset('css2/style2.css') }}" rel="stylesheet" type="text/css" id="theme-opt" />
    <link href="{{ asset('css2/style3.css') }}" rel="stylesheet" type="text/css" id="theme-opt" />
</head>

<body>
    <div class="top">
        <div class="top__header center">
            <div class="top__footer-logo">
                <a class="logo" href="https://alex18w.ru/"><img width="80px" src="{{ asset('img/logo2-1.jpg') }}"
                        alt="logo"></a>
            </div>
            <div class="header-chat">
                <a class="top__header-chat" href="{{ url('message/chat') }}">
                    <div class="send_mail">
                        <p class="send">Задать</p>
                    </div>
                    <img class="mail-chat" src="{{ asset('img/chatGPT2.png') }}" alt="">
                    <div class="send_mail">
                        <p class="send">вопрос</p>
                    </div>
                </a>
            </div>
            <div class="header-right">
                <p style="font-weight: bold;" class="alex">+7 (909) 018-60-...</p>

                <a class="top__footer-mail" href="{{ url('message/mail') }}">
                    <div class="send_mail">
                        <p class="send">Отправить</p>
                    </div>
                    <img class="mail" width="80px" src="{{ asset('img/envelope-gold.svg') }}" alt="">
                    <div class="send_mail">
                        <p class="send">сообщение</p>
                    </div>
                </a>

            </div>
        </div>
        @if (session('text'))
            <p style="margin-left: 25px; color: red">{{ session('text') }}</p>
        @endif

        <div class="heading center">
            <img height="35px" width="35px" style="margin-right: 8px;" src="{{ asset('img/ya.svg') }}"
                alt="photo">
            {{-- <img height="35px" width="35px" style="margin-right: 8px;" src="{{ asset('img/new_logo.svg') }}" alt="photo"> --}}
            {{-- <img height="35px" width="195px" style="margin-right: 8px;" src="{{ asset('img/PRO.svg') }}" alt="photo"> --}}
            <h2 class="content-heading">Обучение Яндекс-Практикум. Курс «Мидл Java‑разработчик»
            </h2>
        </div>

        <div class="heading center">
            <img height="35px" width="35px" src="{{ asset('img/GB.png') }}" alt="photo">
            <h2 class="content-heading">Обучение GeekBrains. Специальность - Разработчик — Frontend-разработчик
            </h2>
        </div>

        <div class="heading center">
            <img height="35px" width="35px" src="{{ asset('img/GB.png') }}" alt="photo">
            <h2 class="content-heading">Обучение GeekBrains. Специальность - Разработчик — Fullstack-разработчик
            </h2>
        </div>

        <div class="top-about center">

            <a href="#"><img id="alex1" class="alex-photo" src="{{ asset('img/alex.jpg') }}"
                    alt="Image"></a>

            <!-- Модальное окно -->
            <div id="modal" class="modal">
                <span class="close">&times;</span>
                <div class="modal-content">
                    <img id="modal-image">
                </div>
            </div>

            <div class="alex-name">
                <h3 class="alex-name_name">Алексей</h3>
                <h2 class="alex-name_surname">Java‑разработчик</h2>
                <p class="alex-text">Образование: инженер-электромеханик</p>
                <p class="alex-text">Прошел курсы:</p>
                <p class="alex-text">- Веб-вёрстка HTML/CSS</p>
                <p class="alex-text">- JavaScript про ECMAScript</p>
                <p class="alex-text">- Основы Node.js</p>
                <p class="alex-text">- Фреймворк Vue.js</p>
                <p class="alex-text">- Фреймворк React JS</p>
                <p class="alex-text">- PHP Framework Laravel</p>
                <p class="alex-text">- Операционные системы и виртуализация (Linux)</p>
                <p class="alex-text">- Базы данных и SQL</p>
                <p class="alex-text">- Контейнеризация Docker</p>
                <p class="alex-text">- Spring, SpringBoot, Spring Security</p>
                <p class="alex-text">- Разработка реактивного приложения при помощи Spring Data и Spring Web: Reactive
                    Stack</p>
                <p class="alex-text">- Разработка приложений с использованием микросервисной архитектуры</p>
                <p class="alex-text">- Развёртывание приложений с использованием CI/CD, Kubernetes, Helm</p>
                <p class="alex-text">- Платформа Apache Kafka</p>
                <p class="alex-text">- Мониторинги и логи с помощью ELK-стека</p>
            </div>
            <div class="alex-chat">
                <a class="chat" href="{{ url('message/chat') }}">
                    <p class="text-chat">задать вопрос</p>
                    <img class="logo-chat" src="{{ asset('img/chatGPT5.png') }}" alt="gpt">
                    <img class="logo-gpt" src="{{ asset('img/chatGPT4.jpg') }}" alt="gpt">
                </a>
                <img class="alex-logo" src="{{ asset('img/logo2-3.JPG') }}" alt="logo">
            </div>
        </div>

        <div class="project center">
            <h3 class="project-title">МОИ ПРОЕКТЫ</h3>
        </div>

        <div class="top-content center">

            <a href="https://alex18w.ru/project/">
                <div class="content-item">
                    <img height="265px" src="{{ asset('img/laravel.JPG') }}" alt="img" class="item-img" />
                    <div class="content-desc">
                        <h3 class="item-name">
                            Интернет-магазин бытовой электроники
                        </h3>
                        <p class="item-text">
                            The PHP Framework Laravel 11
                        </p>
                        <div class="to-project">Перейти к проекту</div>
                    </div>

                </div>
            </a>

            <a href="https://alex18w.ru/project-interno/">
                <div class="content-item">
                    <img height="265px" src="{{ asset('img/vue.JPG') }}" alt="img" class="item-img" />
                    <div class="content-desc">
                        <h3 class="item-name">
                            Интернет-магазин домашней мебели
                        </h3>
                        <p class="item-text">
                            JavaScript-фреймворк Vue.js
                        </p>
                        <div class="to-project">Перейти к проекту</div>
                    </div>
                </div>
            </a>

            <a href="https://alex18w.ru/internet-shop_react/">
                <div class="content-item">
                    <img height="265px" src="{{ asset('img/react.JPG') }}" alt="img" class="item-img" />
                    <div class="content-desc">
                        <h3 class="item-name">
                            Интернет-магазин стильной одежды
                        </h3>
                        <p class="item-text">
                            JavaScript-библиотека React
                        </p>
                        <div class="to-project">Перейти к проекту</div>
                    </div>
                </div>
            </a>
        </div>

        <a href="https://github.com/alex188w/bank">
            <div class="content-item java" style="margin: 0 auto;">
                <img height="100%" src="{{ asset('img/bank_platform.jpg') }}" alt="img" class="item-img" />
                <div class="content-desc1">
                    <h3 class="item-name">
                        Микросервисное Java-приложение
                    </h3>
                    <p class="item-text">
                        Bank-platform с использованием Kubernetes, Helm, мониторинга и логирования (Prometheus, Grafana,
                        Kibana)
                    </p>
                    <div class="to-project">Перейти к проекту (GitHub)</div>
                </div>
            </div>
        </a>
    </div>

    <div class="row   list-icons center">
        <div class="col-lg-4">
            <div class="list-box   list-box-icon-left list-box-icon-md ">
                <div class="list-box-icon icon-font text-auto">
                    <img height="35px" src="{{ asset('img/phone.svg') }}" alt="">
                </div>
                <div class="list-box-info">
                    <div>
                        <p class="h5">Телефон</p>
                        <p class="opacity-5">+7 (909) 018-60-...</p>
                    </div>
                    <div class="list-box-footer"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="list-box   list-box-icon-left list-box-icon-md ">
                <div class="list-box-icon icon-font text-auto">
                    <img height="35px" src="{{ asset('img/envelope.svg') }}" alt="">
                </div>
                <div class="list-box-info">
                    <div>
                        <p class="h5">Email</p>
                        <p class="opacity-5">alex18w@mail.ru</p>
                    </div>
                    <div class="list-box-footer"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="list-box   list-box-icon-left list-box-icon-md ">
                <div class="list-box-icon icon-font text-auto">
                    <img height="35px" src="{{ asset('img/telegram.svg') }}" alt="">
                </div>
                <div class="list-box-info">
                    <div>
                        <p class="h5">Telegram</p>
                        <p class="opacity-5">@alex18w</p>
                    </div>
                    <div class="list-box-footer"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="list-box   list-box-icon-left list-box-icon-md ">
                <div class="list-box-icon icon-font text-auto">
                    <img height="35px" src="{{ asset('img/github-mark.svg') }}" alt="">
                </div>
                <div class="list-box-info">
                    <div>
                        <p class="h5">GitHub</p>
                        <p class="opacity-5">alex188w</p>
                    </div>
                    <div class="list-box-footer"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="visitors center">
        <p class="visitors-count">Количество посещений: {{ $visitorCount->count }}</p>
        <p class="visitors-count">Last visited at: {{ $visitorCount->last_visited_at }}</p>
    </div>

    <div class="top__footer center">
        <div class="top__footer-logo">
            <a class="logo" href="{{ route('welcome') }}"><img width="80px"
                    src="{{ asset('img/logo2-1.jpg') }}" alt="logo"></a>
        </div>

        <p class="Ekaterinburg">©2025 Екатеринбург</p>

        <div class="top__footer-vijet">
            @if (!empty($data) && isset($data->main, $data->wind, $data->weather[0]))
                <div class="weather">
                    <div class="weather-top">
                        <div class="weather__forecast">
                            <img width="28px" src="{{ asset('img/temperature1.png') }}" alt="weather_type">
                            <span class="weather__min">{{ $data->main->temp }} °C</span>
                        </div>
                        <div class="wind">
                            <img style="padding-right: 5px;" width="28px" src="{{ asset('img/wind1.png') }}"
                                alt="weather_type">
                            <span class="weather__min">{{ $data->wind->speed }} м/с</span>
                        </div>
                    </div>
                    <img height="85px" width="85px" class="img-responsive"
                        src="{{ asset('img/' . ($data->weather[0]->icon ?? 'unknown') . '.png') }}">
                    <div class="weather-bottom">
                        <div class="wasser">
                            <img width="28px" src="{{ asset('img/wasser.png') }}" alt="weather_type">
                            <span class="weather__min">{{ $data->main->humidity }} %</span>
                        </div>
                        <div class="pleassure">
                            <img width="28px" src="{{ asset('img/pleassure.png') }}" alt="weather_type">
                            @if (isset($data->main->grnd_level))
                                <span class="weather__min">{{ (int) ($data->main->grnd_level * 0.75) }} мм</span>
                            @endif
                        </div>
                    </div>
                </div>
            @else                
                <div class="weather">
                    <div class="weather__min">Погода временно недоступна</div>
                </div>
            @endif
        </div>

        <div class="top__footer-date">
            <div>
                <p class="date">{{ $date = now()->format('d.m.Y') }}</p>
            </div>

            <div>
                <p id='time' class="time"></p>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/main.js') }}"></script>
</body>
