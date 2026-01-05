import FilterListOutlined from '@mui/icons-material/FilterListOutlined';
import IosShareOutlined from '@mui/icons-material/IosShareOutlined';
import ViewColumnOutlined from '@mui/icons-material/ViewColumnOutlined';
import { IconButton, Stack, Tooltip } from '@mui/material';
import {
  OrganisationList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetCrmOrganisations,
} from '@nodifi/ui';
import { useCallback, useState } from 'react';

const Organisation = () => {
  const [searchValue, setSearchValue] = useState('');
  const { data, isFetching } = useGetCrmOrganisations({ filter: searchValue });

  const handleSearch = useCallback(
    (searchTerm?: string) => {
      if (searchTerm) {
        setSearchValue(searchTerm);
      }
    },
    [setSearchValue]
  );

  return (
    <PageContainer size={'xl'}>
      <PageHeader paddingX={2}>
        <PageTitle
          title={'Organisations'}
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
        <OrganisationList organisations={data?.data} searchable isFetching={isFetching} onSearch={handleSearch} />
      </PageContent>
    </PageContainer>
  );
};

export default Organisation;
