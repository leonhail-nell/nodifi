export type KmAdjustment = { ['adjusted-actual-km']: string; ['adjustment-amount']: string };

export type Option = { id: string | number; value: string };

export type VehicleDetails = {
  imageUrl: string;
  model: string;
  nvic: string;
  newPrice: string;
};

export type TableData = {
  headers: string[];
  rows: string[][];
};

export type AutoDetail = Option & {
  averagekm: string;
  averagekmfor: string;
  averagekmthen: string;
  'class-code': string;
  'class-name': string;
  ['model-name']: string;
  ['nvic-cur']: string;
  ['nvic-model']: string;
  ['release-date']: string;
  retail: string;
  rrp: string;
  trade: string;
  ['trade-low']: string;
  ['year-create']: string;
};

const i18 = new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' });

export function autoDetailsToOptions(autoDetails: AutoDetail[]): Option[] {
  return autoDetails.map((value) => ({
    id: value['nvic-cur'],
    value: value['model-name'],
  }));
}

export function getAutoDetail(autoDetails: AutoDetail[], nvic: string): AutoDetail {
  return autoDetails.find((vehicle) => vehicle['nvic-cur'] === nvic);
}

export function autoDetailToVehicleDetails(autoDetail: AutoDetail): VehicleDetails {
  return {
    imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${autoDetail['nvic-cur']}.jpg`,
    model: autoDetail['nvic-model'],
    nvic: autoDetail['nvic-cur'],
    newPrice: autoDetail['rrp'].slice(0, -2),
  };
}

export function autoDetailToTradeValues(autoDetail: AutoDetail, adjustmentAmount: number): TableData {
  return {
    headers: ['Trade Low', 'Trade', 'Retail Value'],
    rows: [
      [
        `${i18.format(Number(autoDetail['trade-low']))}`,
        `${i18.format(Number(autoDetail.trade))}`,
        `${i18.format(Number(autoDetail.retail))}`,
      ],
      [
        `${i18.format(Number(adjustmentAmount ?? 0) / 3)}`,
        `${i18.format(Number(adjustmentAmount ?? 0) / 2)}`,
        `${i18.format(Number(adjustmentAmount ?? 0))}`,
      ],
      [
        `${i18.format(Number(autoDetail['trade-low']) + Number(adjustmentAmount ?? 0) / 3)}`,
        `${i18.format(Number(autoDetail.trade) + Number(adjustmentAmount ?? 0) / 2)}`,
        `${i18.format(Number(autoDetail.retail) + Number(adjustmentAmount ?? 0))}`,
      ],
    ],
  };
}
