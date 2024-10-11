import {
  AddressHistoryDetails,
  AssetsAndLiabilitiesReadOnly,
  ExpensesTableOld,
  IncomeTable,
  KeyValue,
  PageContent,
  PageLoader,
  PersonalDetails,
  ReferencesTable,
  ScrollToSection,
  ScrollToSectionSidebar,
  SectionHeader,
} from '@/components';
import { ApplicationTypePathname } from '@/constants';
import { useApplication, useApplicationDetails } from '@/hooks';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const ApplicationDetails = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: applicationDetailsData, isFetching: isFetchingApplicationDetails } = useApplicationDetails(application);
  const navigate = useNavigate();

  const handlePersonEdit = useCallback(
    (id: string) => {
      return navigate(`../${ApplicationTypePathname(applicationData?.applicationType)}/people/${id}`);
    },
    [applicationData?.applicationType, navigate]
  );

  const handleExpensesEdit = useCallback(() => {
    return navigate(`../${ApplicationTypePathname(applicationData?.applicationType)}/expenses`);
  }, [applicationData?.applicationType, navigate]);

  const handleAssetsLiabilitiesEdit = useCallback(() => {
    return navigate(`../${ApplicationTypePathname(applicationData?.applicationType)}/assets-and-liabilities`);
  }, [applicationData?.applicationType, navigate]);

  const handleReferenecesEdit = useCallback(() => {
    return navigate(`../${ApplicationTypePathname(applicationData?.applicationType)}/references`);
  }, [applicationData?.applicationType, navigate]);

  const sections = useMemo(() => {
    return [
      ...(applicationDetailsData?.applicants && applicationDetailsData?.applicants?.length > 0
        ? applicationDetailsData.applicants.map((person) => ({
            id: person.id,
            label: person.personDetails.personalDetails.name,
            children: [
              {
                id: `${person.id}-personalDetails`,
                label: 'Personal Details',
              },
              {
                id: `${person.id}-income`,
                label: 'Income',
              },
            ],
          }))
        : []),
      { id: 'generalExpenses', label: 'General Expenses' },
      { id: 'assetsLiabilities', label: 'Assets & Liabilities' },
      { id: 'references', label: 'References' },
    ];
  }, [applicationDetailsData?.applicants]);

  if (isFetchingApplicationDetails) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContent sx={{ height: '100%', minHeight: 0, overflow: 'hidden', mt: 4, pb: 0 }}>
      <ScrollToSection
        sections={sections}
        renderContent={({ refs, currentSection, handleScrollToSection }) => (
          <>
            <ScrollToSectionSidebar
              sections={sections}
              currentSection={currentSection}
              handleScrollToSection={handleScrollToSection}
            />

            <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'auto' }}>
              {applicationDetailsData?.applicants.map((person) => (
                <Stack key={person.id} spacing={4} ref={(el) => (refs[person.id] = el)}>
                  <SectionHeader
                    title={person.personDetails.personalDetails.name ?? ''}
                    onEdit={() => handlePersonEdit(person.id)}
                  />
                  <Stack ref={(el) => (refs[`${person.id}-personalDetails`] = el)}>
                    <PersonalDetails person={person.personDetails} />
                    <AddressHistoryDetails addressHistory={person.personDetails.addressHistory} />
                  </Stack>

                  <Stack spacing={1} ref={(el) => (refs[`${person.id}-income`] = el)}>
                    <Typography variant={'h5'}>Current Income</Typography>
                    <IncomeTable data={person.currentIncomes} situation={NodifiEnumValuesIncomeSituation.Current} />
                  </Stack>

                  <Stack spacing={1}>
                    <Typography variant={'h5'}>Previous Employment</Typography>
                    <IncomeTable data={person.previousIncomes} situation={NodifiEnumValuesIncomeSituation.Previous} />
                  </Stack>
                </Stack>
              ))}

              <Stack spacing={2} ref={(el) => (refs['generalExpenses'] = el)}>
                <SectionHeader title={'General Expenses'} onEdit={handleExpensesEdit} />

                <KeyValue
                  keyText={'Total Monthly Expenses'}
                  valueText={applicationDetailsData?.generalExpenses.totalExpenses.currency}
                />

                {applicationDetailsData?.generalExpenses && (
                  <ExpensesTableOld generalExpenses={applicationDetailsData.generalExpenses} />
                )}
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['assetsLiabilities'] = el)}>
                <SectionHeader title={'Assets & Liabilities'} onEdit={handleAssetsLiabilitiesEdit} />

                {applicationDetailsData?.applicants && applicationDetailsData?.assetsLiabilities && (
                  <AssetsAndLiabilitiesReadOnly assetsLiabilities={applicationDetailsData.assetsLiabilities} />
                )}
              </Stack>

              <Stack spacing={2} ref={(el) => (refs['references'] = el)}>
                <SectionHeader title={'References'} onEdit={handleReferenecesEdit} />

                {applicationDetailsData?.references && (
                  <ReferencesTable references={applicationDetailsData?.references} readOnly />
                )}
              </Stack>
            </Stack>
          </>
        )}
      />
    </PageContent>
  );
};
