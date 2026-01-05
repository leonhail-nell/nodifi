import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, styled, Tooltip } from '@mui/material';
import { GroupsList, PageContainer, PageContent, PageHeader, PageTitle, useGetGroups } from '@nodifi/ui';

const StyledIconButton = styled(IconButton)(({ theme }) => ({
  borderRadius: 4,
  ':hover': {
    backgroundColor: theme.palette.success.lighter,
    color: theme.palette.success.main,
  },
}));

const Groups = () => {
  const { data, isFetching } = useGetGroups({
    showArchived: 0,
  });

  return (
    <PageContainer>
      <PageHeader px={2}>
        <PageTitle
          title={'Groups'}
          endAdornment={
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
        <GroupsList groups={data?.data ?? []} isLoading={isFetching} />
      </PageContent>
    </PageContainer>
  );
};

export default Groups;
