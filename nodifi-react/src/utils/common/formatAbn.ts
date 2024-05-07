/**
 * Formats a string to an ABN format
 * e.g '12333444555' => '12 333 444 555'
 * @param abn
 * @returns string
 */
export const formatAbn = (abn: string) => {
  return abn.replace(/(\d{2})(\d{3})(\d{3})(\d{3})/, '$1 $2 $3 $4');
};
