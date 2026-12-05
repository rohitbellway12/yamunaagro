<div class="modal fade" id="calculatorModal" tabindex="-1" role="dialog" aria-labelledby="calculatorModalLabel">
   <div class="modal-dialog modal-sm calculator-right-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="calculatorModalLabel">@lang('lang_v1.calculator')</h4>
            </div>
            <div class="modal-body">
                <div id="keyboardCalculator" class="keyboard-calculator">
                    <input type="text" id="calculatorDisplay" class="form-control input-lg text-right keyboard-calculator__display"
                        autocomplete="off" inputmode="decimal" placeholder="0">

                    <div class="keyboard-calculator__keys">
                        <button type="button" class="btn btn-danger" data-calc-action="clear">AC</button>
                        <button type="button" class="btn btn-warning" data-calc-action="backspace">Back</button>
                        <button type="button" class="btn btn-default" data-calc-value="%">%</button>
                        <button type="button" class="btn btn-default" data-calc-value="/">/</button>

                        <button type="button" class="btn btn-default" data-calc-value="7">7</button>
                        <button type="button" class="btn btn-default" data-calc-value="8">8</button>
                        <button type="button" class="btn btn-default" data-calc-value="9">9</button>
                        <button type="button" class="btn btn-default" data-calc-value="*">x</button>

                        <button type="button" class="btn btn-default" data-calc-value="4">4</button>
                        <button type="button" class="btn btn-default" data-calc-value="5">5</button>
                        <button type="button" class="btn btn-default" data-calc-value="6">6</button>
                        <button type="button" class="btn btn-default" data-calc-value="-">-</button>

                        <button type="button" class="btn btn-default" data-calc-value="1">1</button>
                        <button type="button" class="btn btn-default" data-calc-value="2">2</button>
                        <button type="button" class="btn btn-default" data-calc-value="3">3</button>
                        <button type="button" class="btn btn-default" data-calc-value="+">+</button>

                        <button type="button" class="btn btn-default" data-calc-value="0">0</button>
                        <button type="button" class="btn btn-default" data-calc-value="00">00</button>
                        <button type="button" class="btn btn-default" data-calc-value=".">.</button>
                        <button type="button" class="btn btn-success" data-calc-action="calculate">=</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .keyboard-calculator__display {
        font-size: 24px;
        height: 52px;
        margin-bottom: 12px;
        font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
    }

    .keyboard-calculator__keys {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }

    .keyboard-calculator__keys .btn {
        min-height: 44px;
        font-size: 17px;
        font-weight: 600;
    }
    /* Calculator modal backdrop remove */
.modal-backdrop {
    display: none !important;
}

body.modal-open {
    overflow: auto !important;
    padding-right: 0 !important;
}

/* Calculator right side position */
#calculatorModal {
    background: transparent !important;
    pointer-events: none;
}

#calculatorModal .calculator-right-dialog {
    position: fixed;
    right: 20px;
    top: 75px;
    margin: 0;
    width: 330px;
    max-width: calc(100vw - 40px);
    transform: translateX(120%);
    transition: transform 0.25s ease;
    pointer-events: auto;
}

#calculatorModal.in .calculator-right-dialog,
#calculatorModal.show .calculator-right-dialog {
    transform: translateX(0);
}

#calculatorModal .modal-content {
    border: 0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.22);
}

@media (max-width: 480px) {
    #calculatorModal .calculator-right-dialog {
        right: 10px;
        left: 10px;
        width: auto;
        max-width: none;
    }
}
</style>

<script>
    (function () {
        function initKeyboardCalculator() {
            var modal = document.getElementById('calculatorModal');
            var display = document.getElementById('calculatorDisplay');
            var calculator = document.getElementById('keyboardCalculator');

            if (!modal || !display || !calculator || calculator.dataset.ready === 'true') {
                return;
            }

            calculator.dataset.ready = 'true';

            function focusDisplay() {
                setTimeout(function () {
                    display.focus();
                    display.select();
                }, 150);
            }

            function insertValue(value) {
                var start = typeof display.selectionStart === 'number' ? display.selectionStart : display.value.length;
                var end = typeof display.selectionEnd === 'number' ? display.selectionEnd : display.value.length;

                display.value = display.value.slice(0, start) + value + display.value.slice(end);
                display.focus();
                display.setSelectionRange(start + value.length, start + value.length);
            }

            function cleanExpression(value) {
                return value
                    .replace(/\s+/g, '')
                    .replace(/(\d+(?:\.\d+)?)%/g, '($1/100)');
            }

            function calculate() {
                var expression = cleanExpression(display.value);

                if (!expression) {
                    return;
                }

                if (!/^[0-9+\-*/%.()]+$/.test(expression)) {
                    display.value = 'Error';
                    return;
                }

                try {
                    var result = Function('"use strict"; return (' + expression + ');')();
                    display.value = Number.isFinite(result) ? parseFloat(result.toFixed(10)).toString() : 'Error';
                    // display.select();
                } catch (error) {
                    display.value = 'Error';
                    // display.select();
                }
            }

            calculator.addEventListener('click', function (event) {
                var button = event.target.closest('button');

                if (!button) {
                    return;
                }

                if (button.dataset.calcValue) {
                    if (display.value === 'Error') {
                        display.value = '';
                    }

                    insertValue(button.dataset.calcValue);
                    return;
                }

                if (button.dataset.calcAction === 'clear') {
                    display.value = '';
                    focusDisplay();
                    return;
                }

                if (button.dataset.calcAction === 'backspace') {
                    if (display.value === 'Error') {
                        display.value = '';
                    } else {
                        var start = typeof display.selectionStart === 'number' ? display.selectionStart : display.value.length;
                        var end = typeof display.selectionEnd === 'number' ? display.selectionEnd : display.value.length;

                        if (start !== end) {
                            display.value = display.value.slice(0, start) + display.value.slice(end);
                            display.setSelectionRange(start, start);
                        } else if (start > 0) {
                            display.value = display.value.slice(0, start - 1) + display.value.slice(start);
                            display.setSelectionRange(start - 1, start - 1);
                        }
                    }

                    display.focus();
                    return;
                }

                if (button.dataset.calcAction === 'calculate') {
                    calculate();
                }
            });

            display.addEventListener('keydown', function (event) {
                if (event.ctrlKey || event.metaKey) {
                    return;
                }

                if (event.key === 'Enter' || event.key === '=') {
                    event.preventDefault();
                    calculate();
                    return;
                }

                if (event.key === 'Escape') {
                    event.preventDefault();
                    $('#calculatorModal').modal('hide');
                    return;
                }

                if (event.key.toLowerCase() === 'x') {
                    event.preventDefault();
                    insertValue('*');
                    return;
                }

                if (
                    event.key.length === 1 &&
                    !/[0-9+\-*/%.()]/.test(event.key)
                ) {
                    event.preventDefault();
                }
            });

            $('#calculatorModal').modal({
    backdrop: false,
    show: false,
    keyboard: true
});

            $('#calculatorModal').on('shown.bs.modal', focusDisplay);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initKeyboardCalculator);
        } else {
            initKeyboardCalculator();
        }
    })();
</script>
