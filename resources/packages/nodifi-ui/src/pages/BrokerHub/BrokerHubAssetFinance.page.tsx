import Business from '@mui/icons-material/Business';
import CarRental from '@mui/icons-material/CarRental';
import Note from '@mui/icons-material/Note';
import Person from '@mui/icons-material/Person';
import Work from '@mui/icons-material/Work';
import { Box, Stack, Typography } from '@mui/material';
import {
  NodifiBrokerBibleEnumsApplicantType,
  NodifiBrokerBibleEnumsApplicationType,
  NodifiBrokerBibleEnumsLoanType,
} from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import {
  DataGroup,
  LoanTypeSelector,
  NavigationBack,
  NavigationCard,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../components';
import { AppLoanTypeNameMap, DEFAULT_INDEX } from '../../constants';
import { useBrokerHubContext } from '../../providers';

export const BrokerHubAssetFinancePage = () => {
  const { parsedLenders, loanType, setApplicantType, setLoanType, setLoanCategory } = useBrokerHubContext();
  const navigate = useNavigate();

  return (
    <PageContainer size={loanType ? 'xl' : 'sm'}>
      <Stack sx={{ height: '100%' }}>
        <PageHeader>
          {loanType && <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate(`/broker-hub`) }} />}
          <PageTitle title="LMG Asset Finance Knowledge" />
        </PageHeader>

        {!loanType ? (
          <Stack direction="column" spacing={2} useFlexGap paddingTop={3}>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <NavigationCard
              id="consumerAssetLink"
              title={AppLoanTypeNameMap[NodifiBrokerBibleEnumsApplicationType.ConsumerAsset]}
              icon={CarRental}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Consumer);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Secured);
                setLoanCategory(NodifiBrokerBibleEnumsApplicationType.ConsumerAsset);
              }}
              isListSelection
            />

            <NavigationCard
              id="commercialAssetLink"
              title={AppLoanTypeNameMap[NodifiBrokerBibleEnumsApplicationType.CommercialAsset]}
              icon={Business}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Secured);
                setLoanCategory(NodifiBrokerBibleEnumsApplicationType.CommercialAsset);
              }}
              isListSelection
            />

            <NavigationCard
              id="commericalAssetLowDocLink"
              title={AppLoanTypeNameMap[NodifiBrokerBibleEnumsApplicationType.NoDoc]}
              icon={Note}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
                setLoanType(NodifiBrokerBibleEnumsLoanType.NoDoc);
                setLoanCategory(NodifiBrokerBibleEnumsApplicationType.NoDoc);
              }}
              isListSelection
            />

            <NavigationCard
              id="personalLoanLink"
              title={AppLoanTypeNameMap[NodifiBrokerBibleEnumsApplicationType.PersonalLoan]}
              icon={Person}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Consumer);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Unsecured);
                setLoanCategory(NodifiBrokerBibleEnumsApplicationType.PersonalLoan);
              }}
              isListSelection
            />

            <NavigationCard
              id="businessFundingLink"
              title={AppLoanTypeNameMap[NodifiBrokerBibleEnumsApplicationType.BusinessFunding]}
              icon={Work}
              onClick={() => {
                setApplicantType(NodifiBrokerBibleEnumsApplicantType.Commercial);
                setLoanType(NodifiBrokerBibleEnumsLoanType.Unsecured);
                setLoanCategory(NodifiBrokerBibleEnumsApplicationType.BusinessFunding);
              }}
              isListSelection
            />

            <Box paddingTop={1}>
              <Typography sx={{ color: (theme) => theme.palette.grey[800] }} variant="subtitle2">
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
          <Stack flexGrow="1">
            <DataGroup
              keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
              data={parsedLenders}
              filter={LoanTypeSelector}
            />
          </Stack>
        )}
      </Stack>
    </PageContainer>
  );
};
