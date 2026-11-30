import { appBasePath } from '../bootstrap';

/** Map ISO currency codes → flag image basename under assets/img/flags. */
const CURRENCY_FLAG_MAP = {
    usd: 'en',
    usn: 'en',
    uss: 'en',
    eur: 'europeanunion',
    gbp: 'gb',
    bdt: 'bd',
    inr: 'in',
    sar: 'sa',
    aed: 'ae',
    qar: 'qa',
    kwd: 'kw',
    bhd: 'bh',
    omr: 'om',
    jpy: 'jp',
    cny: 'cn',
    hkd: 'hk',
    twd: 'tw',
    cad: 'ca',
    aud: 'au',
    nzd: 'nz',
    sgd: 'sg',
    myr: 'my',
    thb: 'th',
    idr: 'id',
    vnd: 'vn',
    php: 'ph',
    pkr: 'pk',
    lkr: 'lk',
    npr: 'np',
    try: 'tr',
    rub: 'ru',
    uah: 'ua',
    pln: 'pl',
    czk: 'cz',
    huf: 'hu',
    ron: 'ro',
    sek: 'se',
    nok: 'no',
    dkk: 'dk',
    chf: 'ch',
    zar: 'za',
    ngn: 'ng',
    egp: 'eg',
    kes: 'ke',
    ghs: 'gh',
    brl: 'br',
    mxn: 'mx',
    ars: 'ar',
    clp: 'cl',
    pen: 'pe',
    krw: 'kr',
    ils: 'il',
};

export function currencyFlagCode(currencyCode) {
    const code = String(currencyCode || '')
        .trim()
        .toLowerCase();
    return CURRENCY_FLAG_MAP[code] || code.slice(0, 2);
}

export function currencyFlagUrl(currencyCode) {
    const flag = currencyFlagCode(currencyCode);
    const base = (appBasePath || '').replace(/\/$/, '');
    return `${base}/public/assets/img/flags/${flag}.png`;
}
