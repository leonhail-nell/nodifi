import {
  IndividualsList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetDuplicateIndividuals,
  useGetIndividual,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';

const DuplicateIndividuals = () => {
  const { individual } = useValidatedParams(['individual']);
  const { data: individualData } = useGetIndividual(individual);
  const {
    data: duplicates,
    isSuccess: isSuccessDuplicates,
    isFetching: isFetchingDuplicates,
  } = useGetDuplicateIndividuals(
    {
      firstName: individualData?.firstName,
      ...(individualData?.lastName && { lastName: individualData.lastName }),
      ...(individualData?.phone && { phone: individualData.phone }),
      ...(individualData?.email && { email: individualData.email }),
    },
    {
      enabled: !!individualData?.firstName && !!individualData?.lastName,
      throwOnError: true,
    }
  );

  const individuals = useMemo(
    () => (isSuccessDuplicates ? (duplicates as App.Crm.Individuals.Data.Responses.IndividualRowData[]) : []),
    [duplicates, isSuccessDuplicates]
  );

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Duplicate Individuals'} />
      </PageHeader>
      <PageContent>
        <IndividualsList
          individuals={individuals}
          isPending={isFetchingDuplicates}
          showCheckboxes={false}
          showSearchBar={false}
          showTableActions={false}
        />
      </PageContent>
    </PageContainer>
  );
};

export default DuplicateIndividuals;
