import { LenderResource, LenderResourcesSearch, PageContainer, PageTitle } from '@/components';
import { LenderLogos, LoadingStatus } from '@/constants';
import { useLenderResources } from '@/hooks';
import { KeyOfLenderLogos } from '@/types';
import { Box } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useCallback, useEffect, useState } from 'react';
import { Link } from 'react-router-dom';

export const BrokerHubLenderResourcesPage = () => {
  const { data, status } = useLenderResources({ type: 'lender_hub' });

  const [lenders, setLenders] = useState<LenderResource[]>([]);
  const [searchTerm, setSearchTerm] = useState('');

  const handleChange = useCallback((text: string) => {
    setSearchTerm(text);
  }, []);

  const filteredLenders = useCallback(
    (filter: string) => {
      const keyword = filter.toLocaleLowerCase().trim();

      if (keyword.length === 0) return lenders;

      return lenders.filter((lender: LenderResource) => {
        return lender.name.toLocaleLowerCase().includes(keyword);
      });
    },
    [lenders]
  );

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    setLenders(data?.data || []);
  }, [status, data]);

  return (
    <PageContainer>
      <PageTitle title="Lender Resources" />
      <LenderResourcesSearch
        onChange={handleChange}
        resultCount={filteredLenders(searchTerm).length}
        sx={{
          mb: 4.5,
        }}
      />
      <Grid container rowSpacing={{ xs: 1, sm: 2, md: 3 }} columnSpacing={{ xs: 1, sm: 2, md: 3 }}>
        {filteredLenders(searchTerm).map((lender: LenderResource) => (
          <Grid sm={6} md={3} key={lender.name}>
            <Box
              component={Link}
              to={`/broker-hub/lender-resources/${lender.name}`}
              sx={(theme) => ({
                display: 'flex',
                borderRadius: 2,
                borderWidth: 2,
                borderColor: theme.palette.grey[300],
                alignItems: 'center',
                justifyContent: 'center',
                height: '130px',
                width: '100%',
              })}
            >
              <Box
                component="img"
                sx={{
                  maxWidth: '140px',
                  maxHeight: '100px',
                  justifySelf: 'center',
                }}
                src={LenderLogos[lender.name as KeyOfLenderLogos]}
                alt={lender.name}
                loading="lazy"
              />
            </Box>
          </Grid>
        ))}
      </Grid>
    </PageContainer>
  );
};
