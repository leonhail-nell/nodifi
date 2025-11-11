import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, styled, Tooltip } from '@mui/material';
import { DealsList, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const StyledIconButton = styled(IconButton)(({ theme }) => ({
  borderRadius: 4,
  ':hover': {
    backgroundColor: theme.palette.success.lighter,
    color: theme.palette.success.main,
  },
}));

const Deals = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader paddingX={2}>
        <PageTitle
          title={'Deals'}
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
        <DealsList searchable />
      </PageContent>
    </PageContainer>
  );
};

export default Deals;
