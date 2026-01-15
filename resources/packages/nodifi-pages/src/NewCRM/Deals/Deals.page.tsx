import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { DealsContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Deals = () => {
  return (
    <PageContainer size={false}>
      <PageHeader paddingX={2}>
        <PageTitle
          title={'Deals'}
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
        <DealsContent searchable />
      </PageContent>
    </PageContainer>
  );
};

export default Deals;
