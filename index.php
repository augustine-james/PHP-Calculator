<?php
$expr = '';
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$expr = isset($_POST['expression']) ? trim($_POST['expression']) : '';

	
	if ($expr === '') {
		$error = 'Enter an expression.';
	} elseif (!preg_match('/^[0-9+\-\/\*\(\)\.\s%]+$/', $expr)) {
		$error = 'Expression contains invalid characters.';
	} else {
		
		$evalCode = '$__res = ' . $expr . ';';
		set_error_handler(function($errno, $errstr) use (&$error) {
			
			$error = 'Invalid expression.';
			return true;
		});
		try {
			
			@eval($evalCode);
			if (!isset($__res)) {
				if ($error === '') $error = 'Could not calculate expression.';
			} else {
				$result = $__res;
			}
		} catch (Throwable $t) {
			$error = 'Invalid expression.';
		}
		restore_error_handler();
	}
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>PHP Calculator</title>
	<link rel="stylesheet" href="calculator.css">
</head>
<body>
<main class="calculator-root" aria-labelledby="calc-title">
	<h1 id="calc-title">Calculator</h1>

	<form method="post" class="calculator" onsubmit="return submitExpr()">
		<label for="display" class="visually-hidden">Calculator display</label>
		<input id="display" name="expression" class="display" inputmode="decimal" autocomplete="off" autofocus
			   value="<?php echo htmlspecialchars($expr, ENT_QUOTES); ?>">

		<?php if ($error): ?>
			<div class="status error" role="alert"><?php echo htmlspecialchars($error); ?></div>
		<?php elseif ($result !== null): ?>
			<div class="status ok">= <?php echo htmlspecialchars((string)$result); ?></div>
		<?php endif; ?>

		<div class="buttons" role="group" aria-label="Calculator keypad">
			<!-- row 1 -->
			<button type="button" class="btn func" data-value="(">(</button>
			<button type="button" class="btn func" data-value=")">)</button>
			<button type="button" class="btn func" data-action="back">⌫</button>
			<button type="button" class="btn func" data-action="clear">C</button>

			<!-- digits/operators -->
			<button type="button" class="btn" data-value="7">7</button>
			<button type="button" class="btn" data-value="8">8</button>
			<button type="button" class="btn" data-value="9">9</button>
			<button type="button" class="btn op" data-value="/">÷</button>

			<button type="button" class="btn" data-value="4">4</button>
			<button type="button" class="btn" data-value="5">5</button>
			<button type="button" class="btn" data-value="6">6</button>
			<button type="button" class="btn op" data-value="*">×</button>

			<button type="button" class="btn" data-value="1">1</button>
			<button type="button" class="btn" data-value="2">2</button>
			<button type="button" class="btn" data-value="3">3</button>
			<button type="button" class="btn op" data-value="-">−</button>

			<button type="button" class="btn" data-value="0">0</button>
			<button type="button" class="btn" data-value=">.">.</button>
			<button type="submit" class="btn equal">=</button>
			<button type="button" class="btn op" data-value="+">+</button>
		</div>
	</form>
</main>

<script>

const display = document.getElementById('display');
document.querySelectorAll('.buttons .btn').forEach(btn => {
	btn.addEventListener('click', () => {
		const v = btn.dataset.value;
		const action = btn.dataset.action;
		if (action === 'clear') {
			display.value = '';
			display.focus();
			return;
		}
		if (action === 'back') {
			display.value = display.value.slice(0, -1);
			display.focus();
			return;
		}
		if (v !== undefined) {
			display.value = display.value + v;
			display.focus();
		}
	});
});

function submitExpr() {
	
	const allowed = /^[0-9+\-\/\*\(\)\.\s%]*$/;
	if (!allowed.test(display.value)) {
		alert('Expression contains invalid characters.');
		return false;
	}
	return true; 
}


display.addEventListener('keydown', (e) => {
	if (e.key === 'Enter') {
		e.preventDefault();
		document.querySelector('.equal').click();
	}
});
</script>
</body>
</html>
