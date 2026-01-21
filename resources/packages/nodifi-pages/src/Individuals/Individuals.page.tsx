import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { CrmIndividualsEnumIndividualListView } from '@nodifi/types';
import { IndividualsList, PageContainer, PageContent, PageHeader, PageTitle, useGetIndividuals } from '@nodifi/ui';

const Individuals = () => {
  const { data, isFetching } = useGetIndividuals({
    view: CrmIndividualsEnumIndividualListView.AllIndividuals,
    showArchived: 1,
  });

  return (
    <PageContainer size={false}>
      <PageHeader px={2}>
        <PageTitle
          title={'Individuals'}
          variant={'flexible'}
          endAdornment={
            <Stack direction={'row'} spacing={1}>
              <Tooltip title={'Export'} placement={'top'}>
                <IconButton color={'success'}>
                  <IosShareOutlined />
                </IconButton>
              </Tooltip>
              <Tooltip title={'Columns'} placement={'top'}>
                <IconButton color={'success'}>
                  <ViewColumnOutlined />
                </IconButton>
              </Tooltip>
              <Tooltip title={'Show Filters'} placement={'top'}>
                <IconButton color={'success'}>
                  <FilterListOutlined />
                </IconButton>
              </Tooltip>
            </Stack>
          }
        />
      </PageHeader>
      <PageContent>
        <IndividualsList individuals={data?.data ?? []} isLoading={isFetching} />
      </PageContent>
    </PageContainer>
  );
};

export default Individuals;
