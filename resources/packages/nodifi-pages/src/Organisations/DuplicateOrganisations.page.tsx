import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import {
  DuplicateOrganisationList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetDuplicateOrganisations,
} from '@nodifi/ui';

const DuplicateOrganisations = () => {
  const { data, isFetching } = useGetDuplicateOrganisations({});

  return (
    <PageContainer size={'xl'}>
      <PageHeader paddingX={2}>
        <PageTitle
          title={'Duplicate Organisations'}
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
        <DuplicateOrganisationList organisations={data ?? []} searchable={false} isFetching={isFetching} />
      </PageContent>
    </PageContainer>
  );
};

export default DuplicateOrganisations;
