// Remove non numeric characters from a string. Does not remove decimal points or minus.
export const removeNonNumeric = (val: string) => val.replace(/[^0-9.-]/g, '');
