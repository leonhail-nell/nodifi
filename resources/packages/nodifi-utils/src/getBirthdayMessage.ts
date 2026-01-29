import {
  differenceInCalendarDays,
  differenceInYears,
  format,
  getYear,
  isBefore,
  parseISO,
  setYear,
  startOfDay,
} from 'date-fns';
import { getOrdinalSuffix } from './getOrdinalSuffix';
/**
 * Generates a birthday message for a given person based on their date of birth.
 *
 * The message varies depending on how close the birthday is:
 * - Returns `null` if `dateOfBirth` is not provided or the birthday is more than 30 days away.
 * - Returns a special message if the birthday is today or tomorrow.
 * - Otherwise, returns a message indicating the number of days until the birthday, including the formatted date and the age with ordinal suffix.
 *
 * @param name - The name of the person.
 * @param dateOfBirth - The person's date of birth as an ISO string (e.g., "YYYY-MM-DD").
 * @returns A formatted birthday message string if the birthday is within the next 30 days, otherwise `null`.
 */
export const getBirthdayMessage = (name: string, dateOfBirth: string | null) => {
  if (!dateOfBirth) return null;
  const birthDate = parseISO(dateOfBirth);
  const today = startOfDay(new Date());
  const thisYearBirthday = setYear(birthDate, getYear(today));
  const nextBirthday = isBefore(thisYearBirthday, today) ? setYear(birthDate, getYear(today) + 1) : thisYearBirthday;
  const daysUntilBirthday = differenceInCalendarDays(nextBirthday, today);
  if (daysUntilBirthday > 30) return null;
  const age = differenceInYears(nextBirthday, birthDate);
  const ageWithSuffix = `${age}<sup style="font-size: 10px; color: inherit">${getOrdinalSuffix(age)}</sup>`;

  const day = format(nextBirthday, 'd');
  const month = format(nextBirthday, 'MMMM');
  const formattedDate = `${day}<sup style="font-size: 10px; color: inherit">${getOrdinalSuffix(parseInt(day))}</sup> of ${month}`;

  if (daysUntilBirthday === 0) return `${name}'s ${ageWithSuffix} birthday is today!`;
  if (daysUntilBirthday === 1) return `${name}'s ${ageWithSuffix} birthday is tomorrow, on the ${formattedDate}.`;
  return `${name}'s ${ageWithSuffix} birthday is in ${daysUntilBirthday} days, on the ${formattedDate}.`;
};
