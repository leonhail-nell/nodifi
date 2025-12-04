import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, styled, Tooltip } from '@mui/material';
import { CrmIndividualsEnumIndividualListView } from '@nodifi/types';
import { IndividualsList, PageContainer, PageContent, PageHeader, PageTitle, useGetIndividuals } from '@nodifi/ui';

const StyledIconButton = styled(IconButton)(({ theme }) => ({
  borderRadius: 4,
  ':hover': {
    backgroundColor: theme.palette.success.lighter,
    color: theme.palette.success.main,
  },
}));

const Individuals = () => {
  const { data, isFetching } = useGetIndividuals({
    view: CrmIndividualsEnumIndividualListView.AllIndividuals,
    showArchived: 1,
  });

  return (
    <PageContainer>
      <PageHeader px={2}>
        <PageTitle
          title={'Individuals'}
          actions={
            <Stack direction={'row'} spacing={1}>
              <Tooltip title={'Export'} placement={'top'}>
                <StyledIconButton>
                  <IosShareOutlined />
                </StyledIconButton>
              </Tooltip>
              <Tooltip title={'Columns'} placement={'top'}>
                <StyledIconButton>
                  <ViewColumnOutlined />
                </StyledIconButton>
              </Tooltip>
              <Tooltip title={'Show Filters'} placement={'top'}>
                <StyledIconButton>
                  <FilterListOutlined />
                </StyledIconButton>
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
