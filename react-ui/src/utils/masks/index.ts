import { CurrencyOptions } from '@/components/form/CurrencyField/CurrencyField.types';
import { maskitoTransform } from '@maskito/core';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { merge } from 'lodash';

export const defaultCurrencyOptions: CurrencyOptions = {
  min: 0,
  precision: 2,
  thousandSeparator: ',',
};

export const transformNumberToCurrency = (value: number, options: CurrencyOptions) => {
  return maskitoTransform(String(value), maskitoNumberOptionsGenerator(merge(defaultCurrencyOptions, options)));
};
