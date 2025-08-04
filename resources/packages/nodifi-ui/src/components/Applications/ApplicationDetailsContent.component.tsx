import { Divider, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useApplication } from '../../hooks';
import { IncomeTable } from '../Blocks/Income/IncomeTable.component';
import { ReferencesTable } from '../Blocks/References/ReferencesTable.component';
import { KeyValue } from '../common/KeyValue.component';
import { ScrollToSection } from '../ScrollToSection/ScrollToSection.component';
import { ScrollToSectionSidebar } from '../ScrollToSection/ScrollToSectionSidebar.component';
import { AddressHistoryDetails } from './AddressHistoryDetails.component';
import { AssetsAndLiabilitiesReadOnly } from './AssetsAndLiabilitiesReadOnly.component';
import { ExpensesTable } from './ExpensesTable/ExpensesTable.component';
import { PersonalDetails } from './PersonalDetails.component';
import { SectionHeader } from './SectionHeader.component';

export const ApplicationDetailsContent = ({
  applicationDetailsData,
}: {
  applicationDetailsData?: App.Enablement.Data.Responses.ApplicationData;
}) => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const navigate = useNavigate();

  const handlePersonEdit = useCallback(
    (id: string) => {
      return navigate(`../${applicationData?.applicationFormType}/people/${id}`);
    },
    [applicationData, navigate]
  );

  const handleExpensesEdit = useCallback(() => {
    return navigate(`../${applicationData?.applicationFormType}/expenses`);
  }, [applicationData, navigate]);

  const handleAssetsLiabilitiesEdit = useCallback(() => {
    return navigate(`../${applicationData?.applicationFormType}/assets-and-liabilities`);
  }, [applicationData, navigate]);

  const handleReferencesEdit = useCallback(() => {
    return navigate(`../${applicationData?.applicationFormType}/references`);
  }, [applicationData, navigate]);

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

  return (
    <ScrollToSection
      sections={sections}
      renderContent={({ registerRef, currentSection, handleScrollToSection }) => (
        <>
          <ScrollToSectionSidebar
            sections={sections}
            currentSection={currentSection}
            handleScrollToSection={handleScrollToSection}
          />

          <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'auto' }}>
            {applicationDetailsData?.applicants.map((person) => (
              <Stack key={person.id} spacing={4} ref={(el) => registerRef(person.id, el)}>
                <SectionHeader
                  title={person.personDetails.personalDetails.name ?? ''}
                  onEdit={() => handlePersonEdit(person.id)}
                />
                <Stack ref={(el) => registerRef(`${person.id}-personalDetails`, el)}>
                  <PersonalDetails person={person.personDetails} />
                  <AddressHistoryDetails addressHistory={person.personDetails.addressHistory} />
                </Stack>

                <Stack spacing={1} ref={(el) => registerRef(`${person.id}-income`, el)}>
                  <Typography variant={'h5'}>Current Income</Typography>
                  <IncomeTable data={person.currentIncomes} situation={NodifiEnumValuesIncomeSituation.Current} />
                </Stack>

                <Stack spacing={1}>
                  <Typography variant={'h5'}>Previous Employment</Typography>
                  <IncomeTable data={person.previousIncomes} situation={NodifiEnumValuesIncomeSituation.Previous} />
                </Stack>
              </Stack>
            ))}

            <Stack spacing={2} ref={(el) => registerRef('generalExpenses', el)}>
              <SectionHeader title={'General Expenses'} onEdit={handleExpensesEdit} />

              <Stack direction={'row'} spacing={4}>
                <KeyValue
                  keyText={'General Expenses'}
                  valueText={applicationDetailsData?.generalExpenses.totalExpensesExcludingAccommodation.currency}
                />

                <KeyValue
                  keyText={'Rent / Board'}
                  valueText={applicationDetailsData?.generalExpenses.accommodationExpenses.totalExpenses.currency}
                />

                <Divider orientation={'vertical'} flexItem />

                <KeyValue
                  keyText={'Total Monthly Expenses'}
                  valueText={applicationDetailsData?.generalExpenses.totalExpenses.currency}
                />
              </Stack>

              {applicationDetailsData?.generalExpenses && (
                <ExpensesTable data={applicationDetailsData.generalExpenses} />
              )}
            </Stack>

            <Stack spacing={2} ref={(el) => registerRef('assetsLiabilities', el)}>
              <SectionHeader title={'Assets & Liabilities'} onEdit={handleAssetsLiabilitiesEdit} />

              {applicationDetailsData?.applicants && applicationDetailsData?.assetsLiabilities && (
                <AssetsAndLiabilitiesReadOnly assetsLiabilities={applicationDetailsData.assetsLiabilities} />
              )}
            </Stack>

            <Stack spacing={2} ref={(el) => registerRef('references', el)}>
              <SectionHeader title={'References'} onEdit={handleReferencesEdit} />

              {applicationDetailsData?.references && (
                <ReferencesTable references={applicationDetailsData?.references} readOnly />
              )}
            </Stack>
          </Stack>
        </>
      )}
    />
  );
};
