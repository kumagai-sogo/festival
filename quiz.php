<?php
// ==========================
// 4択クイズ（1問ずつ→最後に採点）
// ==========================
session_start();

/*****************************
 * 設定：ここだけ触ればOK
 *****************************/
$TITLE = 'Volkswagen Festival 4択クイズ';

// 問題は増減自由（choicesは4個、answerは正解のインデックス 0〜3）
$QUESTIONS = [
    [
        'q' => 'サンプルQ1：フォルクスワーゲンの本社がある国は？',
        'choices' => ['ドイツ', '日本', 'アメリカ', 'フランス'],
        'answer'  => 0
    ],
    [
        'q' => 'サンプルQ2：VWで有名なコンパクトカーは？',
        'choices' => ['ビートル', 'カマロ', 'フィアット500', 'ミニ'],
        'answer'  => 0
    ],
    [
        'q' => 'サンプルQ3：自動車のブレーキ補助機能に関係が深いのは？',
        'choices' => ['ABS', 'LSD', 'USB', 'DNS'],
        'answer'  => 0
    ],
    [
        'q' => 'サンプルQ4：タイヤが4本の理由として正しいのは？',
        'choices' => ['安定性のため', '見た目のため', '法律で決まっている', '燃費のため'],
        'answer'  => 0
    ],
    [
        'q' => 'サンプルQ5：運転前に最も大切な確認は？',
        'choices' => ['タイヤ空気圧や異常の確認', '洗車', '音楽プレイリスト', 'SNS投稿'],
        'answer'  => 0
    ],
];
// ここまで問題定義

// オプション：問題順のシャッフル（trueでON）
$SHUFFLE_QUESTIONS = false;
// オプション：選択肢のシャッフル（trueでON）
$SHUFFLE_CHOICES   = false;

/*****************************
 * 初期化
 *****************************/
$total = count($QUESTIONS);
if ($total === 0) {
    $QUESTIONS = [];
    $total = 0;
}

if (isset($_GET['reset'])) {
    unset($_SESSION['quiz_state']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (empty($_SESSION['quiz_state'])) {
    $order = range(0, $total - 1);
    if ($SHUFFLE_QUESTIONS) shuffle($order);

    // 選択肢の表示順を問題ごとに保持（採点のため）
    $choiceOrders = [];
    foreach ($order as $qi) {
        $idxs = [0, 1, 2, 3];
        if ($SHUFFLE_CHOICES) shuffle($idxs);
        $choiceOrders[$qi] = $idxs;
    }

    $_SESSION['quiz_state'] = [
        'step'         => 0,          // 現在の設問番号（0始まり）
        'order'        => $order,     // 出題順（元配列のインデックス）
        'choiceOrders' => $choiceOrders, // 各問題の選択肢並び（元配列のインデックス）
        'answers'      => []          // ユーザーの回答（元配列のインデックスを保存）
    ];
}

$state = &$_SESSION['quiz_state'];

/*****************************
 * POST（回答送信）
 * 値は「元配列の選択肢インデックス」を受け取る
 *****************************/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step = $state['step'];
    if ($step < $total) {
        $qIndex = $state['order'][$step];

        // 回答がない場合はエラー表示用フラグを立ててPRG
        if (!isset($_POST['answer']) || $_POST['answer'] === '') {
            $_SESSION['flash_error'] = '回答を選択してください。';
        } else {
            $selected = (int)$_POST['answer'];
            // 0〜3かつ選択肢存在チェック
            if ($selected >= 0 && $selected < 4 && isset($QUESTIONS[$qIndex]['choices'][$selected])) {
                $state['answers'][$qIndex] = $selected;
                $state['step']++;
            } else {
                $_SESSION['flash_error'] = '不正な入力です。';
            }
        }
    }
    // PRG: 再読み込みでの再POST防止
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

/*****************************
 * ビュー出力
 *****************************/
function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

?>
<!doctype html>
<html lang="ja">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <title><?= h($TITLE) ?></title>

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

        .quiz {
            position: relative;
            padding-block: calc(60 / var(--view-size) * 100vw);
            background-color: #F7F4F4;
            min-height: calc(100svh - var(--footer-h));
        }

        @supports not (height: 100svh) {
            .quiz {
                min-height: calc(100vh - var(--footer-h));
            }
        }

        .card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
            padding: 22px 20px;
            margin: 0 1rem;
        }

        h1 {
            font-size: 1.3rem;
            margin: 0 0 12px
        }

        .meta {
            color: #666;
            font-size: .9rem;
            margin-bottom: 14px
        }

        .q {
            font-weight: 600;
            margin: 16px 0
        }

        .choice {
            margin: 8px 0;
            display: block
        }

        .actions {
            margin-top: 18px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap
        }

        button,
        .btn {
            appearance: none;
            border: none;
            background: #0b7;
            color: #fff;
            padding: 10px 16px;
            border-radius: 999px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            flex-basis: calc(50% - 5px);
            text-align: center;
            font-family: inherit;
        }

        .btn.secondary {
            background: #888
        }

        .error {
            color: #b00;
            background: #fee;
            border: 1px solid #fbb;
            padding: 10px;
            border-radius: 8px;
            margin: 12px 0
        }

        .result {
            font-size: 1.4rem;
            font-weight: 800;
            margin: 6px 0 10px
        }

        .list {
            margin-top: 12px
        }

        .list li {
            margin: 6px 0
        }

        .progress {
            height: 8px;
            background: #eee;
            border-radius: 999px;
            overflow: hidden;
            margin: 8px 0 16px
        }

        .bar {
            height: 100%;
            background: #0b7;
            width: 0%
        }

        .small {
            font-size: .85rem;
            color: #555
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
        <div class="quiz">
            <h2 class="commmon_ttl_01 text_orange">QUIZ</h2>
            <p class="common_subttl text_orange">4択クイズ</p>
            <div class="card">
                <?php
                // フラッシュエラー
                if (!empty($_SESSION['flash_error'])) {
                    echo '<div class="error">' . nl2br(h($_SESSION['flash_error'])) . '</div>';
                    unset($_SESSION['flash_error']);
                }

                if ($total === 0) {
                    echo '<p>現在クイズは設定されていません。</p>';
                    echo '<div class="actions"><a class="btn" href="?reset=1">やり直す</a></div>';
                    echo '</div></div></body></html>';
                    exit;
                }

                $step = $state['step'];

                // -------------------------
                // すべて回答済み → 採点
                // -------------------------
                if ($step >= $total) {
                    $correct = 0;
                    foreach ($state['order'] as $i => $qIndex) {
                        $a = $state['answers'][$qIndex] ?? null;
                        $correctIdx = $QUESTIONS[$qIndex]['answer'];
                        if ($a !== null && $a === $correctIdx) $correct++;
                    }

                    echo '<div class="result">' . h($correct) . ' / ' . h($total) . ' 問正解！</div>';

                    if ($correct === $total) {
                        echo '<p class="small">全問正解おめでとうございます！<br>ショップブースでこの画面をお見せください。<br>プレゼントをお受け取りいただけます。</p>';
                    } else {
                        echo '<p class="small">残念！不正解の問題がありました。もう一度挑戦してください。</p>';
                    }

                    // 詳細（どれを間違えたか）※不要ならこのブロックを削除
                    echo '<ul class="list">';
                    foreach ($state['order'] as $i => $qIndex) {
                        $q = $QUESTIONS[$qIndex];
                        $user = $state['answers'][$qIndex] ?? null;
                        $ok   = $q['answer'];
                        $mark = ($user === $ok) ? '✅' : '❌';
                        $ua   = ($user !== null) ? ($q['choices'][$user] ?? '未回答') : '未回答';
                        echo '<li>' . $mark . ' Q' . ($i + 1) . '：' . h($q['q']) . '<br><span class="small">あなたの回答：' . h($ua) . ' ／ 正解：' . h($q['choices'][$ok]) . '</span></li>';
                    }
                    echo '</ul>';

                    echo '<div class="actions">';
                    echo '  <a class="btn" href="?reset=1">' . ($correct === $total ? 'もう一度遊ぶ' : 'リトライ') . '</a>';
                    echo '</div>';
                    echo '</div></div><footer><div class="footer_cta"><div class="inner"><div class="row between"><a href="" class="footer_cta_link footer_cta_link_contact">お問い合わせ</a><a href="" class="footer_cta_link footer_cta_link_tel">000-000-0000</a></div><p class="footer_cta_text">©Volksworgen FESTIVAL 実行委員会</p></div></div></footer><div class="fix_footer sp_db"><div class="inner"><a href="survey.php" class="answer_btn">アンケートに答える</a></div></div></body></html>';
                    exit;
                }

                // -------------------------
                // 出題画面
                // -------------------------
                $qIndex = $state['order'][$step];
                $q      = $QUESTIONS[$qIndex];
                $choiceOrder = $state['choiceOrders'][$qIndex]; // 表示順（元配列のインデックス）

                // 進捗バー
                $percent = ($total > 0) ? floor(($step) / $total * 100) : 0;
                echo '<div class="meta">第 ' . ($step + 1) . ' / ' . $total . ' 問</div>';
                echo '<div class="progress"><div class="bar" style="width:' . $percent . '%"></div></div>';

                echo '<form method="post" action="' . h($_SERVER['PHP_SELF']) . '">';
                echo '  <div class="q">' . h($q['q']) . '</div>';

                foreach ($choiceOrder as $origIdx) {
                    $choiceText = $q['choices'][$origIdx];
                    $id = 'c_' . $step . '_' . $origIdx;
                    // value は「元配列の選択肢インデックス」
                    echo '  <label class="choice"><input type="radio" name="answer" value="' . h($origIdx) . '" required> ' . h($choiceText) . '</label>';
                }

                echo '  <div class="actions">';
                echo '    <button type="submit">次へ</button>';
                echo '    <a class="btn secondary" href="?reset=1">最初からやり直す</a>';
                echo '  </div>';
                echo '</form>';

                ?>
            </div>
        </div>
        <footer>
            <div class="footer_cta">
                <div class="inner">
                    <div class="row between">
                        <a href="" class="footer_cta_link footer_cta_link_contact">お問い合わせ</a>
                        <a href="" class="footer_cta_link footer_cta_link_tel">000-000-0000</a>
                    </div>
                    <p class="footer_cta_text">©Volksworgen FESTIVAL 実行委員会</p>
                </div>
            </div>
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
