// Remove non numeric characters from a string. Does not remove decimal points.
export const removeNonNumeric = (val: string) => val.replace(/[^0-9.]/g, '');
