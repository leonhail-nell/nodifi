/**
 * Formats a string to an ACN format
 * e.g '123456789' => '123 456 789'
 * @param acn
 * @returns string
 */
export const formatAcn = (acn: string) => {
  return acn.replace(/(\d{3})(\d{3})(\d{3})/, '$1 $2 $3');
};
