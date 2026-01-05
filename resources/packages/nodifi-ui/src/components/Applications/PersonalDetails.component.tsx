import { Stack, Typography } from '@mui/material';
import { EnumsApplicationsBankruptcyClaimed } from '@nodifi/types';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface PersonalDetailsProps {
  person: App.Enablement.Data.Responses.PersonDetailsData;
}

export const PersonalDetails = ({ person }: PersonalDetailsProps) => {
  const { personalDetails, citizenshipInformation, idInformation, creditInformation } = person;
  const { driversLicence, medicare, passport, proofOfAge } = idInformation;

  const hasNoIdInformation = useMemo(() => {
    return !driversLicence && !medicare && !passport && !proofOfAge;
  }, [driversLicence, medicare, passport, proofOfAge]);

  return (
    <Stack spacing={2} padding={2}>
      <Typography variant={'h4'}>Personal Details</Typography>
      <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue keyText={'Mobile Number'} valueText={formatPhoneWithPattern(personalDetails.mobileNumber)} />
        <KeyValue keyText={'Other Phone'} valueText={formatPhoneWithPattern(personalDetails.otherPhone)} />
        <KeyValue keyText={'Email'} valueText={personalDetails.email} />
        <KeyValue
          keyText={'Date of Birth'}
          valueText={personalDetails.dateOfBirth && format(personalDetails.dateOfBirth, 'dd/MM/yyyy')}
        />
        <KeyValue keyText={'Gender'} valueText={personalDetails.gender} />
        <KeyValue keyText={'Marital Status'} valueText={personalDetails.maritalStatus} />
        <KeyValue keyText={'Dependants'} valueText={personalDetails.dependants?.numberOfDependants} />
        <KeyValue keyText={'Age of Dependants'} valueText={personalDetails.dependants?.ageOfDependants.join(', ')} />
      </LayoutGrid>

      <Typography variant={'h4'}>Citizenship Information</Typography>
      <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue keyText={'Primary Citizenship'} valueText={citizenshipInformation.primaryCountryOfCitizenship} />
        <KeyValue keyText={'Secondary Citizenship'} valueText={citizenshipInformation.secondaryCountryOfCitizenship} />
        <KeyValue keyText={'Visa Number'} valueText={citizenshipInformation.visaType} />
        <KeyValue
          keyText={'Visa Expiry'}
          valueText={
            citizenshipInformation.visaExpiryDate && format(citizenshipInformation.visaExpiryDate, 'dd/MM/yyyy')
          }
        />
      </LayoutGrid>

      <Typography variant={'h4'}>ID Information</Typography>

      {hasNoIdInformation && <Typography color={'text.secondary'}>No ID Information entered.</Typography>}

      {driversLicence && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Drivers Licence</Typography>
          <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
            <KeyValue keyText={'Licence Number'} valueText={driversLicence.licenceNumber} />
            <KeyValue
              keyText={'Expiry'}
              valueText={driversLicence.expiryDate && format(driversLicence.expiryDate, 'dd/MM/yyyy')}
            />
            <KeyValue keyText={'Issuing State'} valueText={driversLicence.state} />
            <KeyValue keyText={'Card Number'} valueText={driversLicence.cardNumber} />
          </LayoutGrid>
        </Stack>
      )}

      {medicare && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Medicare</Typography>
          <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
            <KeyValue keyText={'Medicare Number'} valueText={medicare.number} />
            <KeyValue keyText={'Position on Card'} valueText={medicare.cardPosition} />
            <KeyValue keyText={'Expiry'} valueText={medicare.expiryDate && format(medicare.expiryDate, 'dd/MM/yyyy')} />
            <KeyValue keyText={'Card Colour'} valueText={medicare.cardType} />
          </LayoutGrid>
        </Stack>
      )}

      {passport && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Passport</Typography>
          <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
            <KeyValue keyText={'Passport Number'} valueText={passport.number} />
            <KeyValue keyText={'Country of Issue'} valueText={passport.countryOfIssue} />
            <KeyValue
              keyText={'Issue Date'}
              valueText={passport.issueDate && format(passport.issueDate, 'dd/MM/yyyy')}
            />
            <KeyValue
              keyText={'Expiry Date'}
              valueText={passport.expiryDate && format(passport.expiryDate, 'dd/MM/yyyy')}
            />
          </LayoutGrid>
        </Stack>
      )}

      {proofOfAge && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Proof of Age Card</Typography>
          <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
            <KeyValue keyText={'Card Number'} valueText={proofOfAge.number} />
            <KeyValue keyText={'Issuing State'} valueText={proofOfAge.state} />
          </LayoutGrid>
        </Stack>
      )}

      <Typography variant={'h4'}>Credit Information</Typography>
      <LayoutGrid container variant={'container'} spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
        <KeyValue
          keyText={'Equifax - Comprehensive Credit Score'}
          valueText={creditInformation.comprehensiveCreditScore}
        />
        <KeyValue keyText={'Equifax - One Score'} valueText={creditInformation.oneScore} />
        <KeyValue keyText={'Equifax - Negative Data Score'} valueText={creditInformation.negativeDataScore} />
        <KeyValue keyText={'Equifax - 1.1 Score'} valueText={creditInformation.oneToOneScore} />
        <KeyValue keyText={'Credit Defaults'} valueText={creditInformation.creditDefaults} />
        <KeyValue keyText={'Previous Bankrupt?'} valueText={creditInformation.bankruptcyClaimed} />
        {(creditInformation.bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Current ||
          creditInformation.bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged) && (
          <KeyValue
            keyText={'Date Declared'}
            valueText={
              creditInformation.bankruptcyDeclaredDate && format(creditInformation.bankruptcyDeclaredDate, 'dd/MM/yyyy')
            }
          />
        )}
        {creditInformation.bankruptcyClaimed === EnumsApplicationsBankruptcyClaimed.Discharged && (
          <KeyValue
            keyText={'Date Discharged'}
            valueText={
              creditInformation.bankruptcyDischargedDate &&
              format(creditInformation.bankruptcyDischargedDate, 'dd/MM/yyyy')
            }
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
