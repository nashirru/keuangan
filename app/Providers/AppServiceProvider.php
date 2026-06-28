<?php

namespace Illuminate\Support {
    if (!function_exists('Illuminate\Support\extension_loaded')) {
        function extension_loaded($name) {
            if ($name === 'intl') {
                return true;
            }
            return \extension_loaded($name);
        }
    }
}

namespace {
    if (!class_exists('NumberFormatter')) {
        class NumberFormatter {
            public const CURRENCY = 1;
            public const DECIMAL = 2;
            public const PERCENT = 3;
            public const IGNORE = 0;

            public const MAX_FRACTION_DIGITS = 0;
            public const FRACTION_DIGITS = 1;

            public function __construct($locale, $style) {}

            public function setAttribute($attribute, $value) {
                return true;
            }

            public function formatCurrency($value, $currency) {
                if ($currency === 'IDR') {
                    return 'Rp ' . number_format((float) $value, 0, ',', '.');
                }
                return $currency . ' ' . number_format((float) $value, 2, '.', ',');
            }

            public function format($value) {
                return number_format((float) $value, 0, ',', '.');
            }
        }
    }
}

namespace App\Providers {

    use App\Models\Transaction;
    use App\Models\FundTransfer;
    use App\Models\PayrollPeriod;
    use App\Observers\TransactionObserver;
    use App\Observers\FundTransferObserver;
    use App\Observers\PayrollPeriodObserver;
    use Filament\Tables\Columns\TextColumn;
    use Filament\Tables\Columns\Summarizers\Summarizer;
    use Illuminate\Support\ServiceProvider;

    class AppServiceProvider extends ServiceProvider
    {
        public function register(): void
        {
            //
        }

        public function boot(): void
        {
            if (str_starts_with(config('app.url'), 'https://')) {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }

            Transaction::observe(TransactionObserver::class);
            FundTransfer::observe(FundTransferObserver::class);
            PayrollPeriod::observe(PayrollPeriodObserver::class);

            TextColumn::macro('moneyIdr', function () {
                return $this->formatStateUsing(function ($state) {
                    if ($state === null || $state === '') {
                        return null;
                    }
                    if (!is_numeric($state)) {
                        return $state;
                    }
                    return 'Rp ' . number_format((float) $state, 0, ',', '.');
                });
            });

            Summarizer::macro('moneyIdr', function () {
                return $this->formatStateUsing(function ($state) {
                    if ($state === null || $state === '') {
                        return null;
                    }
                    if (!is_numeric($state)) {
                        return $state;
                    }
                    return 'Rp ' . number_format((float) $state, 0, ',', '.');
                });
            });
        }
    }
}

