import { findKey } from 'lodash';
import { pascalToSentence } from './pascalToSentence';

/**
 * Retrieves an object containing the `id` and the corresponding `name` from a given record of kinds.
 * The `name` is derived by finding the key in `kinds` that matches the provided `id` and then converting
 * that key from PascalCase to a sentence format. If the `id` is not found in `kinds`, an empty string is used for `name`.
 *
 * @param {T} kinds - A record where the keys are in PascalCase and the values are strings, representing different kinds.
 * @param {string} [id] - The identifier used to find the corresponding name in the `kinds` record. Optional.
 * @returns An object containing the `id` and its corresponding `name`. If `id` is not found, `name` will be an empty string.
 *
 * @typeparam T - A type extending `Record<string, string>`, representing a record where both keys and values are strings.
 *
 * @example
 * // Assuming a record of kinds like this:
 * const animalKinds = { DogKind: "1", CatKind: "2" };
 *
 * // Usage of the function:
 * const result = getKindById(animalKinds, "1");
 * // result would be { id: "1", name: "Dog Kind" }
 */
export const getKindById = <T extends Record<string, string>>(kinds: T, id?: string) => {
  const name = pascalToSentence(findKey(kinds, (v) => v === id) || '');

  return {
    id,
    name,
  };
};
