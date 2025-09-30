import { Divider, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AddressHistoryDetails,
  AssetsAndLiabilitiesTable,
  ExpensesTable,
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
} from '../../../../../components';
import { useApplication, useGetIndividualPersonDetails } from '../../../../../hooks';

export const IndividualCommercialPersonDetails = ({
  node,
}: {
  node: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}) => {
  const { application, structure } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: individualPersonData, isLoading } = useGetIndividualPersonDetails(application, node?.entity.id, {
    useErrorBoundary: true,
  });
  const navigate = useNavigate();

  const handleDetailsEdit = useCallback(() => {
    return navigate(
      `../../../../${applicationData?.applicationFormType}/discovery/role-tree/${structure}/${node.id}/details`
    );
  }, [applicationData, navigate, structure, node.id]);

  const handleGeneralExpensesEdit = useCallback(() => {
    return navigate(
      `../../../../${applicationData?.applicationFormType}/discovery/role-tree/${structure}/${node.id}/expenses`
    );
  }, [applicationData, navigate, structure, node.id]);

  const handleAssetsLiabilitiesEdit = useCallback(() => {
    return navigate(
      `../../../../${applicationData?.applicationFormType}/discovery/role-tree/${structure}/${node.id}/assets-and-liabilities`
    );
  }, [applicationData, navigate, structure, node.id]);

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
    <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 2, pb: 0 }}>
      <ScrollToSection
        sections={sections}
        renderContent={({ registerRef, currentSection, handleScrollToSection }) => (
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

                  {individualPersonData?.generalExpenses && (
                    <ExpensesTable data={individualPersonData?.generalExpenses} />
                  )}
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
          </>
        )}
      />
    </PageContent>
  );
};
export default IndividualCommercialPersonDetails;
