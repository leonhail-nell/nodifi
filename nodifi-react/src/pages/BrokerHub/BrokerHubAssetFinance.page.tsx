import { DataGroup, NavigationCard } from '@/components';
import { AppLoanTypeNameMap, ApplicantType, DEFAULT_INDEX, LoanType } from '@/constants';
import { LoanTypeSelector } from '@/pages/BrokerHub/components';
import { useBrokerHubContext } from '@/providers';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { Business, CarRental, Person, Work } from '@mui/icons-material';
import { Box, Stack, Typography } from '@mui/material';

export const BrokerHubAssetFinancePage = () => {
  const { applicableLenders, loanType, setApplicantType, setLoanType, setLoanCategory } = useBrokerHubContext();

  return (
    <Stack maxWidth={!loanType ? 'sm' : undefined} m={!loanType ? 'auto' : undefined} flexGrow="1">
      <Stack direction="column" spacing={2} flexGrow="1">
        <Typography variant="h1">LMG Asset Finance Knowledge</Typography>

        {!loanType ? (
          <Stack direction="column" spacing={2} useFlexGap paddingTop={3}>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <NavigationCard
              id="consumerAssetLink"
              title={AppLoanTypeNameMap[NodifiEnumValuesAppLoanType.ConsumerAsset]}
              icon={CarRental}
              onClick={() => {
                setApplicantType(ApplicantType.Consumer);
                setLoanType(LoanType.Secured);
                setLoanCategory(NodifiEnumValuesAppLoanType.ConsumerAsset);
              }}
              isLink={true}
            />

            <NavigationCard
              id="commercialAssetLink"
              title={AppLoanTypeNameMap[NodifiEnumValuesAppLoanType.CommercialAsset]}
              icon={Business}
              onClick={() => {
                setApplicantType(ApplicantType.Commercial);
                setLoanType(LoanType.Secured);
                setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
              }}
              isLink
            />

            <NavigationCard
              id="personalLoanLink"
              title={AppLoanTypeNameMap[NodifiEnumValuesAppLoanType.PersonalLoan]}
              icon={Person}
              onClick={() => {
                setApplicantType(ApplicantType.Consumer);
                setLoanType(LoanType.Unsecured);
                setLoanCategory(NodifiEnumValuesAppLoanType.PersonalLoan);
              }}
              isLink={true}
            />

            <NavigationCard
              id="businessFundingLink"
              title={AppLoanTypeNameMap[NodifiEnumValuesAppLoanType.BusinessFunding]}
              icon={Work}
              onClick={() => {
                setApplicantType(ApplicantType.Commercial);
                setLoanType(LoanType.Unsecured);
                setLoanCategory(NodifiEnumValuesAppLoanType.BusinessFunding);
              }}
              isLink
            />

            <Box paddingTop={1}>
              <Typography color={(theme) => theme.palette.grey[800]} variant="subtitle2">
                The information provided on this website is provided for general education purposes, it should not be
                relied upon for the purpose of entering into any legal or financial commitments. While we have made
                every attempt to ensure that the information contained in this Site has been obtained from reliable
                sources, Nodifi is not responsible for any errors or omissions, or for the results obtained from the use
                of this information. All information in this Site is provided “as is”, with no guarantee of
                completeness, accuracy, timeliness or of the results obtained from the use of this information, and
                without warranty of any kind, express or implied, including, but not limited to warranties of
                performance, merchantability and fitness for a particular purpose. In no event will Nodifi, its related
                entities, agents or employees thereof be liable to you or anyone else for any decision made or action
                taken in reliance on the information in this Site or for any consequential, special or similar damages.
              </Typography>
            </Box>
          </Stack>
        ) : (
          <DataGroup
            keys={Object.keys(applicableLenders[DEFAULT_INDEX]?.items || [])}
            data={applicableLenders}
            filter={LoanTypeSelector}
          />
        )}
      </Stack>
    </Stack>
  );
};
