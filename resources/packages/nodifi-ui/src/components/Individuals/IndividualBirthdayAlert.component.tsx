import CakeOutlined from '@mui/icons-material/CakeOutlined';
import { Alert, Typography } from '@mui/material';
import { getOrdinalSuffix } from '@nodifi/utils';
import { differenceInCalendarDays, differenceInYears, format, getYear, isBefore, parseISO, setYear } from 'date-fns';
import { useMemo } from 'react';

export const IndividualBirthdayAlert = ({ firstName, dateOfBirth }: { firstName: string; dateOfBirth: string }) => {
  const birthdayMessage = useMemo(() => {
    const birthDate = parseISO(dateOfBirth);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let nextBirthday = setYear(birthDate, getYear(today));
    if (isBefore(nextBirthday, today)) {
      nextBirthday = setYear(birthDate, getYear(today) + 1);
    }

    const age = differenceInYears(nextBirthday, birthDate);
    const daysUntilBirthday = differenceInCalendarDays(nextBirthday, today);

    const ageWithSuffix = `${age}${getOrdinalSuffix(age)}`;

    if (daysUntilBirthday > 30) {
      return null;
    }

    if (daysUntilBirthday === 0) {
      return `${firstName}'s ${ageWithSuffix} birthday is today!`;
    }

    if (daysUntilBirthday === 1) {
      return `${firstName} ${ageWithSuffix} birthday is tomorrow, on the ${format(nextBirthday, "do 'of' MMMM")}.`;
    }

    return `${firstName} ${ageWithSuffix} birthday is in ${daysUntilBirthday} days, on the ${format(nextBirthday, "do 'of' MMMM")}.`;
  }, [dateOfBirth, firstName]);

  if (!birthdayMessage) {
    return null;
  }

  return (
    <Alert severity="info" icon={<CakeOutlined />}>
      <Typography variant="body2">{birthdayMessage}</Typography>
    </Alert>
  );
};
