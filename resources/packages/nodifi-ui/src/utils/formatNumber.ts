/**
 * Formats a number with a specified unit using `Intl.NumberFormat`.
 *
 * This function takes a numeric value and formats it according to the
 * `Intl.NumberFormat` API, using the 'en-AU' locale and a given unit.
 * If no value is provided, it returns an empty string.
 *
 * @param {string | number | null} [value] - The numeric value to format. If the value is `null` or `undefined`, an empty string is returned.
 * @param {Intl.NumberFormatOptions['unit']} [unit='fluid-ounce'] - The unit to format the number with. Defaults to 'fluid-ounce'.
 *
 * @returns {string} - The formatted number with the unit (e.g., '10 fl oz'). If no value is provided, it returns an empty string.
 */
type FormatNumberProps = {
  value?: string | number | null;
  unit?: string | undefined;
  options?: Intl.NumberFormatOptions;
};

export const formatNumber = (options: FormatNumberProps): string => {
  if (!options.value) return '';

  return new Intl.NumberFormat(
    'en-AU',
    options.options
      ? options.options
      : options.unit
        ? { style: 'unit', unit: options.unit, unitDisplay: 'short' }
        : { style: 'decimal' }
  ).format(Number(options.value));
};
