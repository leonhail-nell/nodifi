import {
  AddressHistoryDetails,
  AssetsAndLiabilitiesTable,
  ExpensesTableOld,
  IncomeTable,
  KeyValue,
  NavigationBack,
  Node,
  PageContent,
  PageLoader,
  PersonalDetails,
  ScrollToSection,
  ScrollToSectionSidebar,
  SectionHeader,
} from '@/components';
import { useGetIndividualPersonDetails } from '@/hooks';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';

export const IndividualPersonDetails = ({ node }: { node: App.ApplicationForms.RoleTree.Data.Responses.NodeData }) => {
  const { application } = useParams();
  const { data: individualPersonData, isLoading } = useGetIndividualPersonDetails(application, node?.entity.id, {
    useErrorBoundary: true,
  });

  const sections = useMemo(() => {
    return [
      { id: 'details', label: 'Details' },
      { id: 'generalExpenses', label: 'General Expenses' },
      { id: 'assetsLiabilities', label: 'Assets & Liabilities' },
    ];
  }, []);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 4, pb: 0 }}>
      <ScrollToSection
        sections={sections}
        renderContent={({ refs, currentSection, handleScrollToSection }) => (
          <>
            <Stack spacing={2}>
              <NavigationBack to={'../../'} label={'Back'} direction={'column'} buttonProps={{ fullWidth: true }} />

              <ScrollToSectionSidebar
                sections={sections}
                currentSection={currentSection}
                handleScrollToSection={handleScrollToSection}
                node={
                  <Node
                    primary
                    hideDeleteAction
                    data={{
                      nodeId: node.id,
                      kindName: node.entity.kind?.name,
                      kindId: node.entity.kind?.id,
                      partKindName: node.kind?.name,
                      partKindId: node.kind?.id,
                      entityName: node.entity.name,
                      abn: 'abn' in node.entity ? node.entity.abn : '',
                      acn: 'acn' in node.entity ? node.entity.acn : '',
                      mobileNumber: 'phone' in node.entity ? node.entity.phone : '',
                      email: 'email' in node.entity ? node.entity.email : '',
                    }}
                  />
                }
              />
            </Stack>

            <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'hidden' }}>
              <Stack spacing={2} ref={(el) => (refs['details'] = el)}>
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
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['generalExpenses'] = el)}>
                <SectionHeader title={'General Expenses'} />

                <Stack spacing={2}>
                  <KeyValue
                    keyText={'Total Monthly Expenses'}
                    valueText={individualPersonData!.generalExpenses.totalExpenses.currency}
                  />

                  <ExpensesTableOld generalExpenses={individualPersonData?.generalExpenses} />
                </Stack>
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['assetsLiabilities'] = el)}>
                <SectionHeader title={'Assets & Liabilities'} />

                <AssetsAndLiabilitiesTable
                  assetsLiabilities={individualPersonData?.assetsLiabilities}
                  showHeaderTotals
                />
              </Stack>
            </Stack>
          </>
        )}
      />
    </PageContent>
  );
};
