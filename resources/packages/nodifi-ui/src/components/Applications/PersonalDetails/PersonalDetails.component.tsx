import { KeyValue, LayoutGrid } from '@/components';
import { formatPhoneWithPattern } from '@/utils';
import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';

export interface PersonalDetailsProps {
  person: App.Enablement.Data.Responses.PersonDetailsData;
}

export const PersonalDetails = ({ person }: PersonalDetailsProps) => {
  const { personalDetails, citizenshipInformation, idInformation, creditInformation } = person;

  return (
    <Stack spacing={2} padding={2}>
      <Typography variant={'h4'}>Personal Details</Typography>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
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
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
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
      <Stack spacing={1}>
        <Typography variant={'h6'}>Drivers Licence</Typography>
        <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
          <KeyValue keyText={'Licence Number'} valueText={idInformation.driversLicence.licenceNumber} />
          <KeyValue
            keyText={'Expiry'}
            valueText={
              idInformation.driversLicence.expiryDate && format(idInformation.driversLicence.expiryDate, 'dd/MM/yyyy')
            }
          />
          <KeyValue keyText={'Issuing State'} valueText={idInformation.driversLicence.state} />
          <KeyValue keyText={'Card Number'} valueText={idInformation.driversLicence.cardNumber} />
        </LayoutGrid>
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h6'}>Medicare</Typography>
        <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
          <KeyValue keyText={'Medicare Number'} valueText={idInformation.medicare.number} />
          <KeyValue keyText={'Position on Card'} valueText={idInformation.medicare.cardPosition} />
          <KeyValue
            keyText={'Expiry'}
            valueText={idInformation.medicare.expiryDate && format(idInformation.medicare.expiryDate, 'dd/MM/yyyy')}
          />
          <KeyValue keyText={'Card Colour'} valueText={idInformation.medicare.cardType} />
        </LayoutGrid>
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h6'}>Passport</Typography>
        <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 3 }}>
          <KeyValue keyText={'Passport Number'} valueText={idInformation.passport.number} />
          <KeyValue keyText={'Country of Issue'} valueText={idInformation.passport.countryOfIssue} />
          <KeyValue
            keyText={'Issue Date'}
            valueText={idInformation.passport.issueDate && format(idInformation.passport.issueDate, 'dd/MM/yyyy')}
          />
          <KeyValue
            keyText={'Expiry Date'}
            valueText={idInformation.passport.expiryDate && format(idInformation.passport.expiryDate, 'dd/MM/yyyy')}
          />
        </LayoutGrid>
      </Stack>

      <Typography variant={'h4'}>Credit Information</Typography>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4, lg: 2.4 }}>
        <KeyValue
          keyText={'Equifax - Comprehensive Credit Score'}
          valueText={creditInformation.comprehensiveCreditScore}
        />
        <KeyValue keyText={'Equifax - One Score'} valueText={creditInformation.oneScore} />
        <KeyValue keyText={'Equifax - Negative Data Score'} valueText={creditInformation.negativeDataScore} />
        <KeyValue keyText={'Equifax - 1.1 Score'} valueText={creditInformation.oneToOneScore} />
        <KeyValue keyText={'Credit Defaults'} valueText={creditInformation.creditDefaults ?? 'None'} />
        <KeyValue
          keyText={'Previous Bankrupt?'}
          valueText={creditInformation.bankruptcyPart9 ? 'Yes - Current Part 9' : 'None'}
        />
        {creditInformation.bankruptcyDeclaredDate && (
          <KeyValue
            keyText={'Date Declared'}
            valueText={format(creditInformation.bankruptcyDeclaredDate, 'dd/MM/yyyy')}
          />
        )}
        {creditInformation.bankruptcyDischargedDate && (
          <KeyValue
            keyText={'Date Discharged'}
            valueText={format(creditInformation.bankruptcyDischargedDate, 'dd/MM/yyyy')}
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
