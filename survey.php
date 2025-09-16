<?php
// 簡易CSRFトークン（セッション必須）
session_start();
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
$token = $_SESSION['token'];

// ★ ワンタイム送信用 nonce（毎回描画時に更新）
$_SESSION['form_nonce'] = bin2hex(random_bytes(16));
$formNonce = $_SESSION['form_nonce'];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <title>Volkswagen Festival ご来場アンケート</title>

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
            font-size: 16px;
        }

        .survey {
            position: relative;
            padding-block: calc(60 / var(--view-size) * 100vw);
            background-color: #F7F4F4;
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
            font-size: calc(16 / var(--view-size) * 100vw);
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
                <form method="post" action="submit.php" novalidate>
                    <div id="errorBox" class="error" style="display:none"></div>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="form_nonce" value="<?= htmlspecialchars($formNonce, ENT_QUOTES, 'UTF-8') ?>">
                    <!-- ハニーポット（bot対策） -->
                    <div class="hidden">
                        <label>Do not fill this in: <input type="text" name="company"></label>
                    </div>

                    <fieldset>
                        <legend>Q1: あなたの性別は？ <span class="required">※必須</span></legend>
                        <div class="q">
                            <label><input type="radio" name="q1_gender" value="男性" required> 男性</label>
                            <label><input type="radio" name="q1_gender" value="女性"> 女性</label>
                            <label><input type="radio" name="q1_gender" value="回答しない"> 回答しない</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Q2: 何名でご来場されましたか？ <span class="required">※必須</span></legend>
                        <div class="q">
                            <label><input type="radio" name="q2_party" value="1人" required> 1人</label>
                            <label><input type="radio" name="q2_party" value="2人"> 2人</label>
                            <label><input type="radio" name="q2_party" value="3人"> 3人</label>
                            <label><input type="radio" name="q2_party" value="4人以上"> 4人以上</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Q3: 良かった催し物（複数回答可）</legend>
                        <div class="q">
                            <?php
                            $events = [
                                "ふあふあドーム",
                                "バルーンサーキット",
                                "野菜の的当て",
                                "VRシミュレーター",
                                "ラジコン",
                                "ドローン",
                                "キッズエンジニア",
                                "なりきりレーサー",
                                "謎解き",
                                "ゴルフ体験",
                                "ネイル・メイク体験",
                                "ボディケア体験",
                                "子ども免許証づくり",
                                "マシュマロフォンダント",
                                "チョークアート教室",
                                "オリジナルプレート作成",
                                "宝石石鹸づくり",
                                "金子先生トークショー",
                                "クラシックカルテット",
                                "マジックショー",
                                "大道芸（クラウンロト）"
                            ];
                            foreach ($events as $ev) {
                                $id = 'ev_' . md5($ev);
                                echo '<label><input type="checkbox" name="q3_favorites[]" value="' . htmlspecialchars($ev, ENT_QUOTES, 'UTF-8') . '" id="' . $id . '"> ' . htmlspecialchars($ev, ENT_QUOTES, 'UTF-8') . '</label>';
                            }
                            ?>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Q4: イベントの満足度について <span class="required">※必須</span></legend>
                        <div class="q">
                            <label><input type="radio" name="q4_satisfaction" value="良かった" required> 良かった</label>
                            <label><input type="radio" name="q4_satisfaction" value="普通"> 普通</label>
                            <label><input type="radio" name="q4_satisfaction" value="良くなかった"> 良くなかった</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Q5: 評価の理由をお聞かせください</legend>
                        <div class="q">
                            <textarea name="q5_comment" rows="5" style="width:100%" placeholder="改善点やご要望があればご記入ください"></textarea>
                            <!-- <div class="note">※任意</div> -->
                        </div>
                    </fieldset>

                    <div class="actions">
                        <button type="submit">送信する</button>
                    </div>
                </form>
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

    <!-- plgin js-->
    <script>
        // 送信時: 必須チェック + ボタン無効化（多重クリック防止）
        document.querySelector("form").addEventListener("submit", function(e) {
            const errorBox = document.getElementById("errorBox");
            errorBox.style.display = "none";
            errorBox.innerHTML = "";

            let errors = [];
            if (!document.querySelector("input[name='q1_gender']:checked")) errors.push("Q1: 性別を選択してください。");
            if (!document.querySelector("input[name='q2_party']:checked")) errors.push("Q2: 来場人数を選択してください。");
            if (!document.querySelector("input[name='q4_satisfaction']:checked")) errors.push("Q4: 満足度を選択してください。");

            if (errors.length > 0) {
                e.preventDefault();
                errorBox.innerHTML = errors.join("<br>");
                errorBox.style.display = "block";
                window.scrollTo({
                    top: errorBox.offsetTop - 20,
                    behavior: "smooth"
                });
                return;
            }

            // 多重送信防止
            const btn = document.getElementById("submitBtn");
            btn.disabled = true;
            btn.textContent = "送信中…";
        });
    </script>

</body>

</html>
