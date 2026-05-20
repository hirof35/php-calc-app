<?php
// 初期値の設定
$display = '';
$message = '';

// フォームが送信された場合の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $display = isset($_POST['display']) ? $_POST['display'] : '';
    $action  = isset($_POST['action']) ? $_POST['action'] : '';

    switch ($action) {
        case 'C':
            // クリア
            $display = '';
            break;
        case '=':
            // 計算実行
            if ($display !== '') {
                try {
                    $result = calculateScientific($display);
                    $display = $result;
                } catch (Exception $e) {
                    $message = $e->getMessage();
                }
            }
            break;
        default:
            // ボタンの値をディスプレイに追加
            $display .= $action;
            break;
    }
}

/**
 * 関数電卓の計算ロジック
 */
function calculateScientific($expression) {
    // 安全性のためのバリデーション（許可する文字・関数を制限）
    // 許可：数字、四則演算、括弧、ドット、主要な数学関数
    $allowed_pattern = '/^[0-9\+\-\*\/\.\(\)\s]|sin|cos|tan|log|sqrt|pi|pow|e$/i';
    
    // 数学関数や定数をPHPの関数・定数に置換
    $expr = str_replace(
        ['sin', 'cos', 'tan', 'log', 'sqrt', 'pi', 'e'],
        ['sin', 'cos', 'tan', 'log', 'sqrt', 'M_PI', 'M_E'],
        $expression
    );

    // 簡易的な構文チェック
    if (preg_match('/[a-zA-Z]/', str_replace(['sin', 'cos', 'tan', 'log', 'sqrt', 'M_PI', 'M_E'], '', $expr))) {
        throw new Exception("不正な文字が含まれています");
    }

    // evalによる計算（※実務では注意が必要ですが、学習・個人利用向けに簡略化しています）
    // ゼロ除算の検知用エラーハンドラー
    set_error_handler(function($errno, $errstr) {
        throw new Exception("計算エラー（0除算など）");
    });

    try {
        $result = @eval("return $expr;");
        restore_error_handler();
        
        if ($result === false || $result === null) {
            throw new Exception("数式が正しくありません");
        }
        return $result;
    } catch (ParseError $e) {
        restore_error_handler();
        throw new Exception("構文エラー");
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP 関数電卓</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f2f5; margin: 0; }
        .calculator { background: #333; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); width: 320px; }
        .display { width: 100%; height: 50px; background: #fff; border: none; border-radius: 5px; font-size: 1.2rem; text-align: right; padding: 5px 10px; box-sizing: border-box; margin-bottom: 15px; }
        .error { color: #ff6b6b; font-size: 0.85rem; margin-bottom: 10px; text-align: center; min-height: 20px; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        button { height: 45px; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; background: #e0e0e0; transition: background 0.2s; }
        button:hover { background: #d5d5d5; }
        .btn-op { background: #ff9f0a; color: white; }
        .btn-op:hover { background: #cc7f08; }
        .btn-func { background: #555; color: white; font-size: 0.9rem; }
        .btn-func:hover { background: #666; }
        .btn-clear { background: #a5a5a5; }
        .btn-clear:hover { background: #909090; }
    </style>
</head>
<body>

<div class="calculator">
    <!-- すべてのボタン操作を同じページにPOST送信するフォーム -->
    <form method="POST" action="">
        <input type="text" name="display" class="display" value="<?php echo htmlspecialchars($display, ENT_QUOTES, 'UTF-8'); ?>" readonly>
        <div class="error"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        
        <div class="grid">
            <!-- 関数ボタン -->
            <button type="submit" name="action" value="sin(" class="btn-func">sin</button>
            <button type="submit" name="action" value="cos(" class="btn-func">cos</button>
            <button type="submit" name="action" value="tan(" class="btn-func">tan</button>
            <button type="submit" name="action" value="C" class="btn-clear">C</button>

            <button type="submit" name="action" value="log(" class="btn-func">log</button>
            <button type="submit" name="action" value="sqrt(" class="btn-func">√</button>
            <button type="submit" name="action" value="pi" class="btn-func">π</button>
            <button type="submit" name="action" value="/" class="btn-op">÷</button>

            <!-- 数字・演算子ボタン -->
            <button type="submit" name="action" value="7">7</button>
            <button type="submit" name="action" value="8">8</button>
            <button type="submit" name="action" value="9">9</button>
            <button type="submit" name="action" value="*" class="btn-op">×</button>

            <button type="submit" name="action" value="4">4</button>
            <button type="submit" name="action" value="5">5</button>
            <button type="submit" name="action" value="6">6</button>
            <button type="submit" name="action" value="-" class="btn-op">-</button>

            <button type="submit" name="action" value="1">1</button>
            <button type="submit" name="action" value="2">2</button>
            <button type="submit" name="action" value="3">3</button>
            <button type="submit" name="action" value="+" class="btn-op">+</button>

            <button type="submit" name="action" value="0">0</button>
            <button type="submit" name="action" value=".">.</button>
            <button type="submit" name="action" value="(" class="btn-func">(</button>
            <button type="submit" name="action" value=")" class="btn-func">)</button>
            
            <!-- イコールボタン（横幅いっぱいに広げる場合は調整してください） -->
            <button type="submit" name="action" value="=" class="btn-op" style="grid-column: span 4; background: #248afd;">=</button>
        </div>
    </form>
</div>

</body>
</html>
