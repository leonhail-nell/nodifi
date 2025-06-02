import { Box, MenuItem, Select, Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FinancialYearOptions, OverviewDefaultFilter, OverviewFilterFields } from '../../constants';
import { useFeatureAccess, useGetReferralStatistics } from '../../hooks';
import { OverviewFiltersType } from '../../types';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

type ReferralOverviewProps = {
  referralHubs: App.ReferralHubs.Data.ReferralHubData[];
  disableUserFilter?: boolean;
  disablePartnerFilter?: boolean;
};

export const ReferralOverview = ({ referralHubs, disableUserFilter, disablePartnerFilter }: ReferralOverviewProps) => {
  const { isAccessible } = useFeatureAccess();
  const [filter, setFilter] = useState<OverviewFiltersType>({
    ...OverviewDefaultFilter,
    showOwnReferrals: {
      active: isAccessible('canSelectAppOwnerOthers'),
      value: disableUserFilter ? '0' : '1',
    },
  });
  const { data } = useGetReferralStatistics(filter);

  const handleChangeFilter = useCallback(
    (type: string, value: string | null) =>
      setFilter({
        ...filter,
        [type]: {
          active: true,
          value: value,
        },
      }),

    [filter]
  );

  return (
    <Stack spacing={1}>
      <Typography variant={'h2'}>Deal Overview</Typography>
      <Stack spacing={3} width={'100%'}>
        <LayoutGrid breakPoints={{ xs: 12, sm: 4, lg: 3 }} spacing={3}>
          {!disableUserFilter && isAccessible('canSelectAppOwnerOthers') && (
            <ToggleButtonGroup
              value={filter.showOwnReferrals.value}
              onChange={(_, value) => handleChangeFilter(OverviewFilterFields.showOwnReferrals, value)}
              fullWidth
              exclusive
            >
              <ToggleButton value={'0'} sx={{ flex: 1 }}>
                All Users
              </ToggleButton>
              <ToggleButton value={'1'} sx={{ flex: 1 }}>
                Me
              </ToggleButton>
            </ToggleButtonGroup>
          )}

          <Select
            value={filter.interval.value}
            onChange={(e) => handleChangeFilter(OverviewFilterFields.interval, e.target.value)}
            fullWidth
          >
            {FinancialYearOptions.map((interval) => (
              <MenuItem key={interval.value} value={interval.value}>
                {interval.label}
              </MenuItem>
            ))}
          </Select>

          {!disablePartnerFilter && (
            <Select
              value={filter.referralHub.value}
              onChange={(e) => handleChangeFilter(OverviewFilterFields.referralHub, e.target.value)}
              fullWidth
            >
              <MenuItem value={'all'}>All Partners</MenuItem>
              {referralHubs.map((referralHub) => (
                <MenuItem key={referralHub.id} value={referralHub.id}>
                  {referralHub.name}
                </MenuItem>
              ))}
            </Select>
          )}
        </LayoutGrid>

        <LayoutGrid breakPoints={{ xs: 12, sm: 4 }} spacing={3}>
          <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
            <Typography variant={'h2'}>{data?.submitted ?? 0}</Typography>
            <Typography variant={'body2'}>Submitted</Typography>
          </Box>
          <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
            <Typography variant={'h2'}>{data?.active ?? 0}</Typography>
            <Typography variant={'body2'}>Active</Typography>
          </Box>
          <Box bgcolor={(theme) => theme.palette.grey[50]} p={3} borderRadius={2}>
            <Typography variant={'h2'}>{data?.settled ?? 0}</Typography>
            <Typography variant={'body2'}>Settled</Typography>
          </Box>
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
