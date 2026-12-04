export var hashrateConverter = (lang) => ({
    activeType: 'h',
    prefixes: ['', 'k', 'M', 'G', 'T', 'P', 'E', 'Z'],
    types: [
        { code: 'h', name: lang == 'ru' ? 'Hash (Хеши)' : 'Hash', unit: 'H/s' },
        { code: 'sol', name: lang == 'ru' ? 'Sol (Солы)' : 'Sol', unit: 'Sol/s' },
        { code: 'g', name: lang == 'ru' ? 'Graph (Графы)' : 'Graph', unit: 'G/s' },
        { code: 'c', name: lang == 'ru' ? 'Cuckoos' : 'Cuckoos', unit: 'C/s' },
        { code: 'k', name: lang == 'ru' ? 'Key (Ключи)' : 'Key', unit: 'K/s' }
    ],
    values: {},
    init() {
        this.resetWithBase(1000, 'M');
    },

    changeType(typeCode) {
        this.activeType = typeCode;
        let currentField = this.prefixes.find(p => this.values[p] !== '' && !isNaN(this.cleanNumber(this.values[p]))) || '';
        let currentVal = this.cleanNumber(this.values[currentField]) || 0;
        this.updateFromField(currentVal.toString(), currentField);
    },

    resetWithBase(val, prefix) {
        this.updateFromField(val.toString(), prefix);
    },

    filterKey(event) {
        const key = event.key;

        if (event.ctrlKey || event.metaKey || key.length > 1) return;

        if (/[0-9]/.test(key)) return;

        if (key === '.' || key === ',') {
            const currentString = event.target.value;

            if (!currentString.includes('.') && !currentString.includes(',')) return;
        }

        event.preventDefault();
    },

    filterPaste(event) {
        const pasteData = (event.clipboardData || window.clipboardData).getData('text');
        const cleanData = pasteData.replace(/\s+/g, '').replace(',', '.');

        if (isNaN(parseFloat(cleanData)) || !/^([0-9]+(\.[0-9]+)?)$/.test(cleanData)) event.preventDefault();
    },

    cleanNumber(str) {
        if (typeof str !== 'string') return str;

        return parseFloat(str.replace(/\s+/g, '').replace(',', '.'));
    },

    formatNumber(num) {
        if (isNaN(num) || num === null) return '';
        if (num === 0) return '0';

        if (num % 1 !== 0) {
            let str = num.toFixed(6).replace(/\.?0+$/, '');
            let parts = str.split('.');
            parts[0] = parseInt(parts[0]).toLocaleString('ru-RU');
            return parts.join('.');
        }

        return num.toLocaleString('ru-RU');
    },

    updateFromField(rawValue, targetPrefix) {
        this.values[targetPrefix] = rawValue;

        let numericValue = this.cleanNumber(rawValue);

        if (rawValue === '' || isNaN(numericValue)) {
            this.prefixes.forEach(p => {
                if (p !== targetPrefix) this.values[p] = '';
            });

            return;
        }

        let targetIndex = this.prefixes.indexOf(targetPrefix);
        let baseValue = numericValue * Math.pow(1000, targetIndex);

        this.prefixes.forEach((prefix) => {
            if (prefix === targetPrefix) return;

            let prefixIndex = this.prefixes.indexOf(prefix);
            let convertedValue = baseValue / Math.pow(1000, prefixIndex);

            this.values[prefix] = this.formatNumber(convertedValue);
        });
    },

    getUnitLabel(prefix) {
        let currentType = this.types.find(t => t.code === this.activeType); let unitSign = currentType ? currentType.unit : 'H/s';
        if (prefix === '') return unitSign;
        let displayPrefix = prefix === 'k' ? 'k' : prefix.toUpperCase(); return displayPrefix + unitSign;
    },

    getPrefixName(prefix) {
        let names = lang == 'ru' ? {
            '': 'Базовая единица',
            'k': 'Кило (Kilo)',
            'M': 'Мега (Mega)',
            'G': 'Гига (Giga)',
            'T': 'Тера (Tera)',
            'P': 'Пета (Peta)',
            'E': 'Экса (Exa)',
            'Z': 'Зетта (Zetta)'
        } : {
            '': 'Base unit',
            'k': 'Kilo',
            'M': 'Mega',
            'G': 'Giga',
            'T': 'Tera',
            'P': 'Peta',
            'E': 'Exa',
            'Z': 'Zetta'
        };
        return names[prefix] || '';
    }
});

export var currencyConverter = (allCoins, firstAllowedIds, secondAllowedIds) => ({
    allCoins: allCoins,
    firstAllowedIds: firstAllowedIds,
    secondAllowedIds: secondAllowedIds,

    firstCoinId: null,
    secondCoinId: null,

    firstValue: '1',
    secondValue: '',

    init() {
        if (this.firstFieldCoins.length > 0) this.firstCoinId = this.firstFieldCoins[0].id;

        this.autoSelectSecondCoin();
        this.recalculate('first');
    },

    get firstFieldCoins() {
        return this.allCoins.filter(c => this.firstAllowedIds.includes(c.id));
    },

    get filteredSecondFieldCoins() {
        return this.allCoins.filter(c => this.secondAllowedIds.includes(c.id) && c.id !== this.firstCoinId);
    },

    get firstCoin() {
        return this.allCoins.find(c => c.id === this.firstCoinId) || null;
    },

    get secondCoin() {
        return this.allCoins.find(c => c.id === this.secondCoinId) || null;
    },

    autoSelectSecondCoin() {
        const available = this.filteredSecondFieldCoins;

        if (available.length > 0) {
            if (available.some(c => c.id === this.secondCoinId)) return;

            const usdtCoin = available.find(c => c.abbreviation.toLowerCase() === 'usdt');
            if (usdtCoin) {
                this.secondCoinId = usdtCoin.id;
                return;
            }

            const rubCoin = available.find(c => c.abbreviation.toLowerCase() === 'rub');
            if (rubCoin) {
                this.secondCoinId = rubCoin.id;
                return;
            }

            const btcCoin = available.find(c => c.abbreviation.toLowerCase() === 'btc');
            if (btcCoin) {
                this.secondCoinId = btcCoin.id;
                return;
            }

            this.secondCoinId = available[0].id;
        } else {
            this.secondCoinId = null;
        }
    },

    changeCoin(field, id) {
        const numericId = parseInt(id);
        if (field === 'first') {
            this.firstCoinId = numericId;
            this.autoSelectSecondCoin();
        } else this.secondCoinId = numericId;

        this.recalculate('first');
    },

    updateFromFirst(val) {
        this.firstValue = val;
        this.recalculate('first');
    },

    updateFromSecond(val) {
        this.secondValue = val;
        this.recalculate('second');
    },

    recalculate(baseField) {
        if (!this.firstCoin || !this.secondCoin) {
            this.firstValue = '';
            this.secondValue = '';
            return;
        }

        if (baseField === 'first') {
            let numericVal = this.cleanNumber(this.firstValue);
            if (this.firstValue === '' || isNaN(numericVal)) {
                this.secondValue = '';
                return;
            }

            let usdtAmount = numericVal * parseFloat(this.firstCoin.rate);
            let converted = usdtAmount / parseFloat(this.secondCoin.rate);
            this.secondValue = window.adjustRate(converted)
        } else {
            let numericVal = this.cleanNumber(this.secondValue);
            if (this.secondValue === '' || isNaN(numericVal)) {
                this.firstValue = '';
                return;
            }

            let usdtAmount = numericVal * parseFloat(this.secondCoin.rate);
            let converted = usdtAmount / parseFloat(this.firstCoin.rate);
            this.firstValue = window.adjustRate(converted);
        }
    },

    filterKey(event) {
        const key = event.key;
        if (event.ctrlKey || event.metaKey || key.length > 1) return;
        if (/[0-9]/.test(key)) return;
        if (key === '.' || key === ',') {
            const currentString = event.target.value;
            if (!currentString.includes('.') && !currentString.includes(',')) return;
        }
        event.preventDefault();
    },

    filterPaste(event) {
        const pasteData = (event.clipboardData || window.clipboardData).getData('text');
        const cleanData = pasteData.replace(/\s+/g, '').replace(',', '.');
        if (isNaN(parseFloat(cleanData)) || !/^([0-9]+(\.[0-9]+)?)$/.test(cleanData)) event.preventDefault();
    },

    cleanNumber(str) {
        if (typeof str !== 'string') return str;
        return parseFloat(str.replace(/\s+/g, '').replace(',', '.'));
    },
});
