<?php
session_start();
$success = $_SESSION['flash_success'] ?? '';
$error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <title>送信完了｜Volkswagen Festival ご来場アンケート</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Concert+One&family=Zen+Maru+Gothic:wght@300;400;500;700;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">


    <!-- original css -->
    <link rel="stylesheet" href="css/style.css">

    <!-- favicon -->
    <meta name="robots" content="noindex">
    <style>
        :root {
            --footer-h: 0px;
            /* JSで更新される */
        }

        fieldset {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            margin: 18px 0;
        }

        legend {
            font-weight: bold;
        }

        textarea {
            padding: 4px;
        }

        .survey {
            position: relative;
            padding-block: calc(60 / var(--view-size) * 100vw);
            background-color: #F7F4F4;
            min-height: calc(100svh - var(--footer-h));
        }

        @supports not (height: 100svh) {
            .survey {
                min-height: calc(100vh - var(--footer-h));
            }
        }

        .q {
            margin: 12px 0;
        }

        .q label {
            display: block;
            margin: 6px 0;
        }

        .required {
            color: #d00;
            font-size: 0.9em;
            margin-left: 6px;
        }

        .note {
            font-size: 0.9em;
            color: #666;
        }

        .actions {
            margin-top: 20px
        }

        .error {
            color: #b00;
            background: #fee;
            border: 1px solid #fbb;
            padding: 10px;
            border-radius: 6px;
            margin: 12px 0
        }

        .hidden {
            display: none
        }

        button {
            display: block;
            width: calc(220 / var(--view-size) * 100vw);
            margin: 0 auto calc(8 / var(--view-size) * 100vw);
            background-color: #FC4525;
            color: #fff;
            font-weight: bold;
            padding: calc(10 / var(--view-size) * 100vw) 0;
            position: relative;
            line-height: 1.8;
            border-radius: calc(48 / var(--view-size) * 100vw);
            box-shadow: 0px calc(4 / var(--view-size) * 100vw) calc(8 / var(--view-size) * 100vw) rgba(0, 0, 0, 0.25);
            border: calc(1 / var(--view-size) * 100vw) solid #FC4525;
            font-family: inherit;
            cursor: pointer;
            transition: 0.3s;
        }

        .top_btn {
            appearance: none;
            border: none;
            background: #011E50;
            color: #fff;
            padding: 10px 16px;
            border-radius: 999px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            margin: auto;
            display: block;
            text-align: center;
        }

        @media (hover: hover) and (pointer: fine) {
            button:hover {
                background-color: #fff;
                opacity: 1;
                color: #FC4525;
                box-shadow: none;
                transform: translateY(calc(4 / var(--view-size) * 100vw));
            }
        }
    </style>
</head>

<body>
    <!-- header -->
    <header>
        <div class="header_bg_left"></div>
        <div class="header_bg_right"></div>
        <div class="header_snsarea">
            <p class="copyright">2025 Volkswargen FESTIVAL</p>
        </div>
        <div class="header_sidebar">
            <div class="header_logo">
                <img src="images/header_logo.png" alt="フォルクスワーゲン 西大須・半田・豊明">
            </div>
            <nav class="header_nav">
                <ul>
                    <li>
                        <a href="index.html#event">イベント概要</a>
                    </li>
                    <li>
                        <a href="index.html#event_map">会場マップ</a>
                    </li>
                    <li>
                        <a href="index.html#stage">ステージ・フィールドエリア</a>
                    </li>
                    <li>
                        <a href="index.html#zone_active">アクティブゾーン</a>
                    </li>
                    <li>
                        <a href="index.html#zone_hands">体験ゾーン</a>
                    </li>
                    <li>
                        <a href="index.html#zone_workshop">ワークショップゾーン</a>
                    </li>
                    <li>
                        <a href="index.html#shop">店舗ブース</a>
                    </li>
                    <li>
                        <a href="index.html#access">アクセス</a>
                    </li>
                </ul>
            </nav>
            <div class="header_answer">
                <div class="header_answer_textarea">
                    <p class="header_answer_text">2分でカンタン回答!<br>
                        <span class="text_small"> あなたの声でイベントをもっと楽しく! </span>
                    </p>
                </div>
                <a href="survey.php" class="answer_btn">アンケートに答える</a>
                <div class="header_answer_textarea">
                    <p class="header_answer_text">BOXティッシュプレゼント</p>
                </div>
            </div>
        </div>
    </header>

    <div class="menu_btn">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <main class="main_cont">
        <div class="survey">
            <div class="inner">
                <h2 class="commmon_ttl_01 text_orange">VISITOR SURVEY</h2>
                <p class="common_subttl text_orange">来場者アンケート</p>
                <?php if ($success): ?>
                    <p class="ok"><?= nl2br(htmlspecialchars($success, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php elseif ($error): ?>
                    <p class="ng"><?= nl2br(htmlspecialchars($error, ENT_QUOTES, 'UTF-8')) ?></p>
                <?php else: ?>
                    <p>TOP画面へ戻ってください。</p>
                <?php endif; ?>
                <p class="actions"><a href="survey.php" class="top_btn">TOPに戻る</a></p>
            </div>
        </div>
        <footer>
            <!-- <div class="footer_sns">
                <div class="inner">
                    <div class="row flex_center">
                        <a href="" class="footer_sns_icon">
                            <img src="images/icon_insta.png" alt="">
                        </a>
                        <a href="" class="footer_sns_icon">
                            <img src="images/icon_line.png" alt="">
                        </a>
                    </div>

                </div>
            </div> -->
            <div class="footer_cta">
                <div class="inner">
                    <div class="row between">
                        <a href="" class="footer_cta_link footer_cta_link_contact">お問い合わせ</a>
                        <a href="" class="footer_cta_link footer_cta_link_tel">000-000-0000</a>
                    </div>
                    <p class="footer_cta_text">©Volksworgen FESTIVAL 実行委員会</p>
                </div>
            </div>
            <!-- <div class="footer_btn_area">
                <a href="" class="answer_btn">アンケートに答える</a>
            </div> -->
        </footer>

    </main>

    <!-- original js-->
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/style.js"></script>
    <script>
        $(function() {
            const $footer = $('footer.site-footer, footer').first();
            if (!$footer.length) return;

            function setVars() {
                const h = Math.round($footer.outerHeight());
                document.documentElement.style.setProperty('--footer-h', `${h}px`);
            }

            setVars();
            if ('ResizeObserver' in window) {
                new ResizeObserver(setVars).observe($footer.get(0));
            }
            $(window).on('resize orientationchange', setVars);
            if (document.fonts && document.fonts.ready) document.fonts.ready.then(setVars);
        });
    </script>
</body>

</html>
