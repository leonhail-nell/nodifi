import { Box, Stack, Typography } from '@mui/material';
import { LenderResource } from '@nodifi/types';
import { useCallback, useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { LenderLogos, LoadingStatus } from '../../constants';
import { useLenderResources } from '../../hooks';
import { KeyOfLenderLogos } from '../../types';
import { SearchField } from '../Forms/SearchField.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const BrokerHubLenderResourcesPageContent = () => {
  const [lenders, setLenders] = useState<LenderResource[]>([]);
  const [searchTerm, setSearchTerm] = useState('');

  const { data, status } = useLenderResources({ type: 'lender_hub' });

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
    <Stack spacing={{ xs: 1, sm: 2, md: 3 }}>
      <SearchField
        onSearch={handleChange}
        size="large"
        endInputAdornment={
          <Typography variant="small" sx={(theme) => ({ color: theme.palette.text.secondary })} noWrap>
            {filteredLenders(searchTerm).length}
            {filteredLenders(searchTerm).length === 1 ? ' Result' : ' Results'}
          </Typography>
        }
      />
      <LayoutGrid container spacing={{ xs: 1, sm: 2, md: 3 }} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        {filteredLenders(searchTerm).map((lender: LenderResource) => (
          <Box
            key={lender.name}
            className="lender-logo"
            component={Link}
            to={`/broker-hub/lender-resources/${lender.name}`}
            sx={(theme) => ({
              display: 'flex',
              borderRadius: 1,
              borderWidth: 1,
              borderStyle: 'solid',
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
        ))}
      </LayoutGrid>
    </Stack>
  );
};
