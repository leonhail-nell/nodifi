import {
  AddressHistoryDetails,
  AssetsAndLiabilitiesReadOnly,
  ExpensesTableOld,
  IncomeTable,
  KeyValue,
  PageContainer,
  PageContent,
  PageLoader,
  PersonalDetails,
  ReferencesTable,
  SectionHeader,
} from '@/components';
import { useApplicationDetails } from '@/hooks';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const ApplicationDetails = () => {
  const { application } = useParams();
  const { data: applicationDetailsData, isFetching: isFetchingApplicationDetails } = useApplicationDetails(application);
  const navigate = useNavigate();

  const handleEditApplication = useCallback(() => {
    return navigate('../');
  }, [navigate]);

  if (isFetchingApplicationDetails) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={true}>
      <PageContent>
        <Stack direction={'row'} spacing={2} mt={4}>
          <Stack flexGrow={1} spacing={4}>
            {applicationDetailsData?.applicants.map((person) => (
              <Stack key={person.id} spacing={4}>
                <SectionHeader title={person.personDetails.personalDetails.name ?? ''} onEdit={handleEditApplication} />
                <PersonalDetails person={person.personDetails} />
                <AddressHistoryDetails addressHistory={person.personDetails.addressHistory} />
                <Stack spacing={1}>
                  <Typography variant={'h5'}>Current Income</Typography>
                  <IncomeTable data={person.currentIncomes} situation={NodifiEnumValuesIncomeSituation.Current} />
                </Stack>

                <Stack spacing={1}>
                  <Typography variant={'h5'}>Previous Employment</Typography>
                  <IncomeTable data={person.previousIncomes} situation={NodifiEnumValuesIncomeSituation.Previous} />
                </Stack>
              </Stack>
            ))}

            <Stack spacing={2}>
              <SectionHeader title={'General Expenses'} onEdit={handleEditApplication} />

              <KeyValue
                keyText={'Total Monthly Expenses'}
                valueText={applicationDetailsData?.generalExpenses.totalExpenses.currency}
              />

              <ExpensesTableOld generalExpenses={applicationDetailsData?.generalExpenses} />
            </Stack>

            <Stack spacing={2}>
              <SectionHeader title={'Assets & Liabilities'} onEdit={handleEditApplication} />
              <AssetsAndLiabilitiesReadOnly
                applicants={applicationDetailsData?.applicants}
                assetsLiabilities={applicationDetailsData?.assetsLiabilities}
              />
            </Stack>

            <Stack spacing={2}>
              <SectionHeader title={'References'} onEdit={handleEditApplication} />
              <ReferencesTable references={applicationDetailsData?.references} />
            </Stack>
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
