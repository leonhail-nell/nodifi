/**
 * Validates a Vehicle Identification Number (VIN).
 *
 * A VIN is a 17 character alpha-numeric string that is used to uniquely identify motor vehicles.
 * The VIN must not contain the characters "I", "O", and "Q" to avoid confusion with the digits 1 and 0.
 *
 * @param value - The VIN string to validate.
 * @returns - Returns true if the string is a valid VIN, false otherwise.
 */
export const isValidVIN = (value: string): boolean => {
  const vinRegex = /^[A-HJ-NPR-Z0-9]{17}$/;

  return vinRegex.test(value);
};
