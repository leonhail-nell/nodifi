import CurrencyExchange from '@mui/icons-material/CurrencyExchange';
import DesignServices from '@mui/icons-material/DesignServices';
import Healing from '@mui/icons-material/Healing';
import HomeWork from '@mui/icons-material/HomeWork';
import { Box, Stack, Typography } from '@mui/material';
import {
  NodifiBrokerBibleEnumsApplicantType,
  NodifiBrokerBibleEnumsCategory,
  NodifiBrokerBibleEnumsLoanType,
  NodifiEnumValuesAppLoanType,
} from '@nodifi/types';
import { Link } from 'react-router-dom';
import { NavigationCard, PageContainer, PageTitle } from '../../components';
import { useBrokerHubContext } from '../../providers';

export const BrokerHubCommercialFinancePage = () => {
  const { setApplicantType, setLoanType, setClassification, setLoanCategory } = useBrokerHubContext();

  return (
    <PageContainer size="md">
      <PageTitle title="LMG Commercial Finance Knowledge" />

      <Stack direction="column" spacing={2} useFlexGap>
        <Typography variant="body1">Please select a loan to view:</Typography>
        <Link to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}>
          <NavigationCard
            id="healthCategoryLink"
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
        <Link to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}>
          <NavigationCard
            id="professionalServicesCategoryLink"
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
        <Link to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}>
          <NavigationCard
            id="propertyDevelopmentCategoryLink"
            title={NodifiBrokerBibleEnumsCategory.PropertyDevelopment}
            icon={HomeWork}
            onClick={() => {
              setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
              setLoanType(NodifiBrokerBibleEnumsLoanType.Facility);
              setClassification(NodifiBrokerBibleEnumsCategory.PropertyDevelopment);
              setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
            }}
          />
        </Link>
        <Link to={'/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry'}>
          <NavigationCard
            id="commercialInvestmentCategoryLink"
            title={NodifiBrokerBibleEnumsCategory.CommercialInvestment}
            icon={CurrencyExchange}
            onClick={() => {
              setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
              setLoanType(NodifiBrokerBibleEnumsLoanType.Facility);
              setClassification(NodifiBrokerBibleEnumsCategory.CommercialInvestment);
              setLoanCategory(NodifiEnumValuesAppLoanType.CommercialAsset);
            }}
          />
        </Link>

        <Box paddingTop={1}>
          <Typography sx={{ color: (theme) => theme.palette.grey[800] }} variant="subtitle2">
            The information provided on this website is provided for general education purposes, it should not be relied
            upon for the purpose of entering into any legal or financial commitments. While we have made every attempt
            to ensure that the information contained in this Site has been obtained from reliable sources, Nodifi is not
            responsible for any errors or omissions, or for the results obtained from the use of this information. All
            information in this Site is provided “as is”, with no guarantee of completeness, accuracy, timeliness or of
            the results obtained from the use of this information, and without warranty of any kind, express or implied,
            including, but not limited to warranties of performance, merchantability and fitness for a particular
            purpose. In no event will Nodifi, its related entities, agents or employees thereof be liable to you or
            anyone else for any decision made or action taken in reliance on the information in this Site or for any
            consequential, special or similar damages.
          </Typography>
        </Box>
      </Stack>
    </PageContainer>
  );
};
