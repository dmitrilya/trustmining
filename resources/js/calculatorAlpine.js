const COEF = Object.freeze({
    day: 1,
    month: 30,
    year: 365
});

const BRACKETS = Object.freeze([
    [50000000, 0.22, 9402000],
    [20000000, 0.20, 3402000],
    [5000000, 0.18, 702000],
    [2400000, 0.15, 312000],
    [0, 0.13, 0]
]);

const BASE_TARIFF = 5;
const BASE_UPTIME = 99.7;
const BASE_CURRENCY = 'RUB';

const round2 = value => Math.round(value * 100) / 100;

export var calculatorAlpine = (isWidjet, algorithm, firmwares, tariffs, selVersion, selModel, fee, taxEnabled, rModel, rub, l) => ({
    algorithms: {[algorithm.i]: algorithm},
    firmwares: firmwares,
    tariffs: [...tariffs, { t: BASE_TARIFF, u: BASE_UPTIME }],

    currency: localStorage.getItem('calc_currency') || BASE_CURRENCY,
    view: 'month',
    tariff: tariffs.length ? tariffs[0].t : (localStorage.getItem('calc_tariff') ? parseFloat(localStorage.getItem('calc_tariff')) : BASE_TARIFF),
    version: {
        ...selVersion,
        a: selModel.a,
        n: selModel.n,
        ns: selModel.s,
        b: selModel.b,
        bs: selModel.bs,
        r: selModel.r,
        ra: selModel.ra
    },
    selectedTariff: 0,
    availableFirmwares: [],
    firmware: null,
    profitNumber: 0,
    fee: fee,
    price: '',
    priceCurrency: 'USDT',
    count: 1,
    uptime: tariffs.length ? tariffs[0].u : BASE_UPTIME,
    taxEnabled: taxEnabled,
    taxType: 'ip', // person / ip / legal
    difficultyGrowth: 0,

    hashrate: selVersion.h,
    efficiency: selVersion.e,

    profit: 0,
    dailyIncome: 0,
    dailyConsumption: 0,
    dailyProfit: 0,
    minPriceUSDT: selVersion.p ? (!taxEnabled || selVersion.v ? selVersion.p : selVersion.p * 1.2) : null,
    dailyTax: 0,
    taxHelp: '',
    maxProfitableTariff: null,
    incPercent: 33.33,
    expPercent: 33.33,
    taxPercent: 33.33,
    paybackPeriod: null,
    momentRating: null,

    init() {
        this.momentRating = this.version.ra;
        this.recalculateAll();

        this.$watch('version', () => {
            this.minPriceUSDT = this.price === '' ? (this.version?.p ? (!this.taxEnabled || this.version.v ? this.version.p : this.version.p * 1.2) : null) : (this.priceCurrency == 'USDT' ? this.price : this.price * rub);
            this.availableFirmwares = [];

            if (this.firmware) this.firmware = null;
            else this.recalculateAll();
        });

        this.$watch(
            () => [this.price, this.priceCurrency, this.taxEnabled],
            () => {
                this.minPriceUSDT = this.price === '' ? (this.version?.p ? (!this.taxEnabled || this.version.v ? this.version.p : this.version.p * 1.2) : null) : (this.priceCurrency == 'USDT' ? this.price : this.price * rub);
                this.recalculateAll();
            }
        );

        this.$watch(
            () => [this.currency, this.view, this.tariff, this.fee, this.taxType, this.count, this.uptime, this.profitNumber, this.firmware],
            () => {
                this.recalculateAll();
            }
        );

        if (!isWidjet && rModel) window.addView('asic-model', selModel.i);
    },

    selectTariff(tariff) {
        this.selectedTariff = tariff;
        this.tariff = this.tariffs[tariff].t;
        this.uptime = this.tariffs[tariff].u;
    },

    firmwareCalc(h, e, f, algoProfit, isRub, isCompany, minPriceRubRounded) {
        const fwProfit = algoProfit * h * this.version.c;
        const fwDailyIncomeOne = fwProfit * (100 - f) * (100 - this.fee) * this.uptime / 1000000;
        const fwDailyIncomeCurrency = fwDailyIncomeOne * this.count / (isRub ? rub : 1);

        const fwDailyConsumptionOne = e * h / 1000 * this.tariff * 24 * this.uptime / 100;
        const fwDailyConsumptionCurrency = (fwDailyConsumptionOne * this.count) * (!isRub ? rub : 1);

        let fwDailyProfit = fwDailyIncomeCurrency - fwDailyConsumptionCurrency;

        if (this.taxEnabled) {
            let fwCryptoTaxProfit = (fwDailyIncomeOne - fwDailyConsumptionOne * rub) * this.count / rub;
            if (isCompany && minPriceRubRounded) {
                const fwAmortization = round2(minPriceRubRounded * this.count / 1095);
                fwCryptoTaxProfit -= (fwAmortization / this.count);
            }

            let fwDailyTax = 0;
            if (fwCryptoTaxProfit > 0) {
                if (this.taxType == 'person' || this.taxType == 'ip') {
                    const fwYearProfit = fwCryptoTaxProfit * 365;
                    const matchedBracket = BRACKETS.find(([limit]) => fwYearProfit > limit);
                    fwDailyTax = ((fwYearProfit - matchedBracket[0]) * matchedBracket[1] + matchedBracket[2]) / 365;
                } else {
                    fwDailyTax = fwCryptoTaxProfit * 0.25;
                }
            }

            const fwDailyTaxCurrency = fwDailyTax * (!isRub ? rub : 1);
            fwDailyProfit -= fwDailyTaxCurrency;
        }

        return fwDailyProfit;
    },

    sortFirmwares(algoProfit, isRub, isCompany, minPriceRubRounded) {
        let availableFirmwares = this.firmwares.filter(f => f.v == this.version.i);
        let baseDailyProfit = this.firmwareCalc(this.version.h, this.version.e, 0, algoProfit, isRub, isCompany, minPriceRubRounded);

        if (availableFirmwares.length) availableFirmwares = availableFirmwares.map(f => {
            let up = 0;
            let dailyProfit = this.firmwareCalc(f.h, f.e, f.f, algoProfit, isRub, isCompany, minPriceRubRounded);

            if (baseDailyProfit > 0 && dailyProfit > baseDailyProfit) {
                up = Math.round(((dailyProfit - baseDailyProfit) / baseDailyProfit) * 10000) / 100;
            } else if (baseDailyProfit <= 0 && dailyProfit > 0) {
                up = 100;
            }

            return {
                ...f,
                up: up
            };
        }).sort((a, b) => b.up - a.up);

        this.availableFirmwares = availableFirmwares;
    },

    recalculateAll() {
        if (!this.version) return;

        this.hashrate = this.firmware?.h ?? this.version.h;
        this.efficiency = this.firmware?.e ?? this.version.e;
        const isRub = this.currency == 'RUB';
        const isCompany = this.taxType == 'ip' || this.taxType == 'legal';
        const algoProfit = this.algorithms[this.version.a].p[this.profitNumber].p;

        const profit = algoProfit * this.hashrate * this.version.c;
        const dailyIncomeOne = profit * (100 - (this.firmware?.f ?? 0)) * (100 - this.fee) * this.uptime / 1000000;
        const dailyIncome = dailyIncomeOne * this.count;
        const dailyIncomeCurrency = dailyIncome / (isRub ? rub : 1);
        this.dailyIncome = round2(dailyIncomeCurrency * COEF[this.view]);
        const dailyConsumptionOne = this.efficiency * this.hashrate / 1000 * this.tariff * 24 * this.uptime / 100;
        const dailyConsumption = dailyConsumptionOne * this.count;
        const dailyConsumptionCurrency = dailyConsumption * (!isRub ? rub : 1);
        this.dailyConsumption = round2(dailyConsumptionCurrency * COEF[this.view]);
        let dailyProfit = dailyIncomeCurrency - dailyConsumptionCurrency;
        let dailyProfitOneUSDT = dailyIncomeOne - dailyConsumptionOne * rub;

        this.maxProfitableTariff = Math.floor(dailyIncomeOne / rub / (this.efficiency * this.hashrate / 1000 * 24 * this.uptime / 100) * 100) / 100;

        const minPriceRubRounded = Math.round(this.minPriceUSDT / rub);
        let dailyTax = 0;
        this.taxHelp = '';

        if (this.taxEnabled) {
            let taxHelp = [];
            let cryptoTaxProfit = dailyProfitOneUSDT * this.count / rub;
            let amortization = 0;

            if (isCompany && this.minPriceUSDT) {
                amortization = round2(minPriceRubRounded * this.count / 1095);
                cryptoTaxProfit -= amortization;
                taxHelp.push(`<p class='font-sans text-slate-500 mb-1'>${l['Equipment amortization']}</p>`);
                taxHelp.push(`<span>${l['Price']} ${this.version.n} ${this.version.h}${this.version.m} - <span class='text-indigo-500'>${minPriceRubRounded}</span> ₽ (${l['With VAT']})</span><br>`);
                if (this.count > 1) taxHelp.push(`<span><span class='text-indigo-500'>${minPriceRubRounded}</span> * ${this.count} = <span class='text-indigo-500'>${minPriceRubRounded * this.count}</span></span><br>`);
                taxHelp.push(`<span><span class='text-indigo-500'>${minPriceRubRounded * this.count}</span> / 1095 (3 ${l['y']}) = <span class='text-blue-600 dark:text-blue-400'>${amortization}</span></span><br>`);
            }

            taxHelp.push(`<p class='font-sans text-slate-500 mt-1.5 mb-1'>${l['Tax base']}</p>`);
            taxHelp.push(`<span class='text-emerald-500'>${round2(dailyIncome / rub)}</span> - <span class='text-red-600 dark:text-red-400'>${round2(dailyConsumption)}</span>`);
            if (isCompany && this.minPriceUSDT) taxHelp.push(` - <span class='text-blue-600 dark:text-blue-400'>${amortization}</span>`);

            const cryptoTaxProfitRounded = round2(cryptoTaxProfit);
            taxHelp.push(` = <span class='text-yellow-300'>${cryptoTaxProfitRounded}</span>`);

            if (cryptoTaxProfit <= 0) taxHelp.push(`<p class='font-sans text-slate-500 mt-1.5'>` + (isCompany ? l['You will be able to carry forward losses to the next period of up to 10 years'] : l['Your losses are lost. You cannot carry them over to the next period']) + '</p>');
            else {
                taxHelp.push('<br>');

                if (this.taxType == 'person' || this.taxType == 'ip') {
                    const yearProfit = cryptoTaxProfit * 365;
                    const yearProfitRounded = round2(yearProfit);

                    const matchedBracket = BRACKETS.find(([limit]) => yearProfit > limit);
                    const rate = matchedBracket[1];
                    const fixed = matchedBracket[2];
                    const limitValue = matchedBracket[0];

                    const annualTax = (yearProfit - limitValue) * rate;
                    const annualTaxRounded = round2(annualTax);
                    const annualTaxFixed = fixed + annualTax;
                    const annualTaxFixedRounded = round2(annualTaxFixed);
                    dailyTax = annualTaxFixed / 365;
                    const dailyTaxRounded = round2(dailyTax);

                    if (limitValue == 0) {
                        taxHelp.push(`<p class='font-sans text-slate-500 mt-1.5 mb-1'>${l['Tax rate']} 13%</p>`);
                        taxHelp.push(`<span class='text-yellow-300'>${cryptoTaxProfitRounded}</span> * 0.13 = <span class='text-rose-600 dark:text-rose-400'>${dailyTaxRounded}</span><br>`);
                    } else {
                        taxHelp.push(`<p class='font-sans text-slate-500 mt-1.5 mb-1'>${l['Progressive scale']}</p>`);
                        taxHelp.push(`<span class='text-yellow-300'>${cryptoTaxProfitRounded}</span> * 365 = <span class='text-purple-600 dark:text-purple-400'>${yearProfitRounded}</span> (${l['per year']})<br>`);
                        taxHelp.push(`(<span class='text-purple-600 dark:text-purple-400'>${yearProfitRounded}</span> - ${limitValue}) * ${rate} = <span class='text-amber-800 dark:text-amber-200'>${annualTaxRounded}</span><br>`);
                        taxHelp.push(`${fixed} + <span class='text-amber-800 dark:text-amber-200'>${annualTaxRounded}</span> = <span class='text-green-500'>${annualTaxFixedRounded}</span><br>`);
                        taxHelp.push(`<span class='text-green-500'>${annualTaxFixedRounded}</span> / 365 = <span class='text-rose-600 dark:text-rose-400'>${dailyTaxRounded}</span>`);
                    }
                } else {
                    dailyTax = cryptoTaxProfit * 0.25;
                    taxHelp.push(`<p class='font-sans text-slate-500 mt-1.5 mb-1'>${l['Tax rate']} 25%</p>`);
                    taxHelp.push(`<span class='text-yellow-300'>${cryptoTaxProfitRounded}</span> * 0.25 = <span class='text-rose-600 dark:text-rose-400'>${round2(dailyTax)}</span>`);
                }
            }

            this.taxHelp = taxHelp.join('');
        }
        const dailyTaxCurrency = dailyTax * (!isRub ? rub : 1);
        const dailyTaxOneUSDT = dailyTax / this.count * rub;
        this.dailyTax = round2(dailyTaxCurrency * COEF[this.view]);
        dailyProfit -= dailyTaxCurrency;
        dailyProfitOneUSDT -= dailyTaxOneUSDT;
        this.dailyProfit = round2(dailyProfit * COEF[this.view]);

        this.sortFirmwares(algoProfit, isRub, isCompany, minPriceRubRounded);

        this.paybackPeriod = this.minPriceUSDT ? dailyProfitOneUSDT > 0 ? Math.round(this.minPriceUSDT / dailyProfitOneUSDT) + ' ' + window.pluralize(Math.round(this.minPriceUSDT / dailyProfitOneUSDT), l['Days']) : '∞' : l['No data']
        const total = dailyIncomeCurrency + dailyConsumptionCurrency + dailyTaxCurrency;

        if (total > 0) {
            this.incPercent = (dailyIncomeCurrency / total) * 100;
            this.expPercent = (dailyConsumptionCurrency / total) * 100;
            this.taxPercent = (dailyTaxCurrency / total) * 100;
        } else {
            this.incPercent = this.taxEnabled ? 33.34 : 50;
            this.expPercent = this.taxEnabled ? 33.33 : 50;
            this.taxPercent = this.taxEnabled ? 33.33 : 0;
        }
    }
});