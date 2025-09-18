import { Divider, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { AddressHistoryDetails } from '../../Applications/AddressHistoryDetails.component';
import { ExpensesTable } from '../../Applications/ExpensesTable/ExpensesTable.component';
import { PersonalDetails } from '../../Applications/PersonalDetails.component';
import { SectionHeader } from '../../Applications/SectionHeader.component';
import { KeyValue } from '../../common/KeyValue.component';
import { AssetsAndLiabilitiesTable } from '../AssetsAndLiabilities/AssetsAndLiabilitiesTable.component';
import { IncomeTable } from '../Income/IncomeTable.component';

interface NodeCommercialPersonDetailsProps {
  registerRef: (id: string, element: HTMLElement | null) => void;
  handleDetailsEdit: () => void;
  handleGeneralExpensesEdit: () => void;
  handleAssetsLiabilitiesEdit: () => void;
  individualPersonData?: App.Enablement.Data.Responses.IndividualPersonData;
}

export const NodeCommercialPersonDetails = ({
  registerRef,
  handleDetailsEdit,
  handleGeneralExpensesEdit,
  handleAssetsLiabilitiesEdit,
  individualPersonData,
}: NodeCommercialPersonDetailsProps) => {
  return (
    <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'auto' }}>
      <Stack spacing={2} ref={(el) => registerRef('details', el)}>
        <SectionHeader title={'Details'} onEdit={handleDetailsEdit} />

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
      </Stack>

      <Stack spacing={2} ref={(el) => registerRef('generalExpenses', el)}>
        <SectionHeader title={'General Expenses'} onEdit={handleGeneralExpensesEdit} />

        <Stack spacing={2}>
          <Stack direction={'row'} spacing={4}>
            <KeyValue
              keyText={'General Expenses'}
              valueText={individualPersonData?.generalExpenses.totalExpensesExcludingAccommodation.currency}
            />

            <KeyValue
              keyText={'Rent / Board'}
              valueText={individualPersonData?.generalExpenses.accommodationExpenses.totalExpenses.currency}
            />

            <Divider orientation={'vertical'} flexItem />

            <KeyValue
              keyText={'Total Monthly Expenses'}
              valueText={individualPersonData?.generalExpenses.totalExpenses.currency}
            />
          </Stack>

          {individualPersonData?.generalExpenses && <ExpensesTable data={individualPersonData?.generalExpenses} />}
        </Stack>
      </Stack>

      <Stack spacing={2} ref={(el) => registerRef('assetsLiabilities', el)}>
        <SectionHeader title={'Assets & Liabilities'} onEdit={handleAssetsLiabilitiesEdit} />

        <AssetsAndLiabilitiesTable
          assetsLiabilities={individualPersonData?.assetsLiabilities}
          showHeaderTotals
          showOwners
        />
      </Stack>
    </Stack>
  );
};
