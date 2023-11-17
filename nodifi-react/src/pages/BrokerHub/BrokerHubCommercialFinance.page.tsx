import { DataGroup, NavigationCard } from '@/components';
import { ApplicantType, DEFAULT_INDEX, LoanType } from '@/constants';
import { LoanTypeSelector } from '@/pages/BrokerHub/components';
import { useBrokerHubContext } from '@/providers';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { Business, Work } from '@mui/icons-material';
import { Box, Container, Stack, Typography } from '@mui/material';

export const BrokerHubCommercialFinancePage = () => {
  const { applicableLenders, loanType, setApplicantType, setLoanType, setLoanCategory } = useBrokerHubContext();

  return (
    <Container maxWidth={!loanType ? 'sm' : undefined}>
      <Stack direction="column" spacing={2}>
        <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
          LMG Commercial Finance Knowledge
        </Typography>
        {!loanType ? (
          <Stack direction="column" spacing={2} useFlexGap paddingTop={3}>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <NavigationCard
              title={NodifiEnumValuesAppLoanType.CommercialAsset}
              icon={Business}
              onClick={() => {
                setApplicantType(ApplicantType.Commercial);
                setLoanType(LoanType.Secured);
                setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
              }}
              isLink
            />

            <NavigationCard
              title={NodifiEnumValuesAppLoanType.BusinessFunding}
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
    </Container>
  );
};
