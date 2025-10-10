import { maskitoTransform } from '@maskito/core';
import { maskitoNumberOptionsGenerator, maskitoParseNumber } from '@maskito/kit';
import { merge } from 'lodash';

interface CurrencyOptions {
  min?: number;
  max?: number;
  precision?: number;
  thousandSeparator?: string;
}

export const defaultCurrencyOptions: CurrencyOptions = {
  min: 0,
  precision: 2,
  thousandSeparator: ',',
};

export const YearMask = [/\d/, /\d/, /\d/, /\d/];

export const transformNumberToCurrency = (value: number, options?: CurrencyOptions) => {
  return maskitoTransform(String(value), maskitoNumberOptionsGenerator(merge(defaultCurrencyOptions, options)));
};

export const transformStringToCurrency = (value: string, options?: CurrencyOptions) => {
  return maskitoTransform(value, maskitoNumberOptionsGenerator(merge(defaultCurrencyOptions, options)));
};

export const transformCurrencyToStringNumeric = (value: string) => {
  return String(maskitoParseNumber(value));
};
