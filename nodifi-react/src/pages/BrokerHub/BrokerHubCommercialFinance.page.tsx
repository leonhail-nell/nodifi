import { NavigationCard } from '@/components';
import { useBrokerHubContext } from '@/providers';
import {
  NodifiBrokerBibleEnumsApplicantType,
  NodifiBrokerBibleEnumsCategory,
  NodifiBrokerBibleEnumsLoanType,
  NodifiEnumValuesAppLoanType,
} from '@/types/enums';
import { DesignServices, Healing } from '@mui/icons-material';
import { Box, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const BrokerHubCommercialFinancePage = () => {
  const { loanType, setApplicantType, setLoanType, setClassification, setLoanCategory } = useBrokerHubContext();

  return (
    <Stack maxWidth={!loanType ? 'sm' : undefined} m={!loanType ? 'auto' : undefined} flexGrow="1">
      <Stack direction="column" spacing={2}>
        <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
          LMG Commercial Finance Knowledge
        </Typography>
        <Stack direction="column" spacing={2} useFlexGap paddingTop={3}>
          <Typography variant="body1">Please select a loan to view:</Typography>
          <Link
            id="healthCategoryLink"
            to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}
          >
            <NavigationCard
              title={NodifiBrokerBibleEnumsCategory.Health}
              icon={Healing}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Facility);
                setClassification(NodifiBrokerBibleEnumsCategory.Health);
                setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
              }}
            />
          </Link>

          <Link
            id="professionalServicesCategoryLink"
            to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}
          >
            <NavigationCard
              title={NodifiBrokerBibleEnumsCategory.ProfessionalServices}
              icon={DesignServices}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Facility);
                setClassification(NodifiBrokerBibleEnumsCategory.ProfessionalServices);
                setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
              }}
            />
          </Link>

          <Box paddingTop={1}>
            <Typography color={(theme) => theme.palette.grey[800]} variant="subtitle2">
              The information provided on this website is provided for general education purposes, it should not be
              relied upon for the purpose of entering into any legal or financial commitments. While we have made every
              attempt to ensure that the information contained in this Site has been obtained from reliable sources,
              Nodifi is not responsible for any errors or omissions, or for the results obtained from the use of this
              information. All information in this Site is provided “as is”, with no guarantee of completeness,
              accuracy, timeliness or of the results obtained from the use of this information, and without warranty of
              any kind, express or implied, including, but not limited to warranties of performance, merchantability and
              fitness for a particular purpose. In no event will Nodifi, its related entities, agents or employees
              thereof be liable to you or anyone else for any decision made or action taken in reliance on the
              information in this Site or for any consequential, special or similar damages.
            </Typography>
          </Box>
        </Stack>
      </Stack>
    </Stack>
  );
};
