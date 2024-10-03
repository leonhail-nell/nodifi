import {
  AddressHistoryDetails,
  AssetsAndLiabilitiesTable,
  ExpensesTableOld,
  IncomeTable,
  KeyValue,
  PageContainer,
  PageContent,
  PageLoader,
  PersonalDetails,
  SectionHeader,
} from '@/components';
import { useGetIndividualPersonDetails } from '@/hooks';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useParams } from 'react-router-dom';

export const IndividualPersonDetails = ({ node }: { node: App.ApplicationForms.RoleTree.Data.Responses.NodeData }) => {
  const { application } = useParams();
  const { data: individualPersonData, isLoading } = useGetIndividualPersonDetails(application, node?.entity.id, {
    useErrorBoundary: true,
  });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent spacing={3} marginBlock={4}>
        <SectionHeader title={'Details'} />

        <PersonalDetails person={individualPersonData!.personDetails} />

        <AddressHistoryDetails addressHistory={individualPersonData!.personDetails.addressHistory} />

        <Stack spacing={1}>
          <Typography variant={'h5'}>Current Income</Typography>

          <IncomeTable
            data={individualPersonData!.currentIncomes}
            situation={NodifiEnumValuesIncomeSituation.Current}
          />
        </Stack>

        <Stack spacing={1}>
          <Typography variant={'h5'}>Previous Employment</Typography>

          <IncomeTable
            data={individualPersonData!.previousIncomes}
            situation={NodifiEnumValuesIncomeSituation.Previous}
          />
        </Stack>

        <SectionHeader title={'General Expenses'} />

        <Stack spacing={2}>
          <KeyValue
            keyText={'Total Monthly Expenses'}
            valueText={individualPersonData!.generalExpenses.totalExpenses.currency}
          />

          <ExpensesTableOld generalExpenses={individualPersonData?.generalExpenses} />
        </Stack>

        <SectionHeader title={'Assets & Liabilities'} />

        <AssetsAndLiabilitiesTable assetsLiabilities={individualPersonData?.assetsLiabilities} showHeaderTotals />
      </PageContent>
    </PageContainer>
  );
};
