import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { GroupsList, PageContainer, PageContent, PageHeader, PageTitle, useGetGroups } from '@nodifi/ui';

const Groups = () => {
  const { data: groups, isFetching } = useGetGroups({
    showArchived: 1,
  });

  return (
    <PageContainer>
      <PageHeader px={2}>
        <PageTitle
          title={'Groups'}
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
        <GroupsList groups={groups?.data ?? []} isFetching={isFetching} />
      </PageContent>
    </PageContainer>
  );
};

export default Groups;
