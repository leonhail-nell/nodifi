import { Autocomplete, Chip, FormControlLabel, Stack, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import Switch from '@mui/material/Switch';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { CrmDashboardEnumsIntroducerFilterType, TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import {
  LayoutGrid,
  LayoutGridItem,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PipelineIntroducerExpandedTable,
  useIntroducerGroups,
} from '@nodifi/ui';
import { UseQueryResult } from '@tanstack/react-query';
import { useQueryStates } from 'nuqs';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { introducerDashboardConfig, introducerDashboardSerializer } from './introducerDashboardConfig';

interface PipelineIntroducerExpandedProps {
  title: string;
  dateColumnHeader?: string;
  useData: (params: {
    lastMonth: boolean;
    introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
    introducerGroupIds?: string[];
  }) => UseQueryResult<App.Crm.Dashboard.Data.Responses.PipelineIntroducerExpandedData>;
}

export const PipelineIntroducerExpanded = ({ title, dateColumnHeader, useData }: PipelineIntroducerExpandedProps) => {
  const navigate = useNavigate();
  const [filters, setFilters] = useQueryStates(introducerDashboardConfig);

  const introducerType = filters.introducerType ?? undefined;
  const lastMonth = filters.lastMonth ?? false;
  const introducerGroupIds = useMemo(() => filters.introducerGroupIds ?? [], [filters.introducerGroupIds]);

  const { data: introducerGroups } = useIntroducerGroups();

  const filteredGroups = useMemo(
    () =>
      introducerGroups?.filter((g) => {
        if (introducerType === CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer) {
          return !g.isAfx;
        } else if (introducerType === CrmDashboardEnumsIntroducerFilterType.Afx) {
          return g.isAfx;
        }

        return false;
      }) ?? [],
    [introducerGroups, introducerType]
  );

  const selectedGroups = useMemo(
    () => filteredGroups.filter((g) => introducerGroupIds.includes(g.groupId)),
    [filteredGroups, introducerGroupIds]
  );

  const effectiveIntroducerType = introducerType ?? CrmDashboardEnumsIntroducerFilterType.Both;

  const { data, isLoading, isSuccess } = useData({
    lastMonth,
    introducerType: effectiveIntroducerType,
    introducerGroupIds: introducerGroupIds.length ? introducerGroupIds : undefined,
  });

  if (!isSuccess) {
    return <PageLoader isLoading={isLoading} />;
  }

  return (
    <PageContainer size={false}>
      <PageHeader paddingX={{ xs: 1, sm: 2 }}>
        <PageTitle
          title={title}
          variant={'flexible'}
          startAdornment={
            <NavigationBack
              label="Back"
              buttonProps={{
                onClick: () =>
                  navigate({
                    pathname: paths.dashboard.introducer.href(),
                    search: introducerDashboardSerializer(filters),
                  }),
              }}
            />
          }
          endAdornment={
            <FormControlLabel
              control={
                <Switch checked={lastMonth} onChange={(e) => setFilters({ lastMonth: e.target.checked || null })} />
              }
              label="Last Month"
            />
          }
        />
      </PageHeader>

      <PageContent minHeight={0} overflow={'hidden'} isLoading={isLoading} paddingBottom={0}>
        <LayoutGrid container spacing={2} mx={2} mb={2}>
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <ToggleButtonGroup
              fullWidth
              exclusive
              value={introducerType}
              onChange={(_, newValue) =>
                setFilters({
                  introducerType: newValue,
                  introducerGroupIds: null,
                })
              }
            >
              <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.Afx}>AFX</ToggleButton>
              <ToggleButton value={CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer}>
                Private Introducer
              </ToggleButton>
            </ToggleButtonGroup>
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
            <Autocomplete
              disabled={!introducerType}
              multiple
              fullWidth
              sx={{ flexGrow: 1 }}
              options={filteredGroups}
              getOptionLabel={(option) => option.name}
              value={selectedGroups}
              onChange={(_, newValue) =>
                setFilters({ introducerGroupIds: newValue.length ? newValue.map((g) => g.groupId) : null })
              }
              isOptionEqualToValue={(option, value) => option.groupId === value.groupId}
              renderInput={(params) => <TextField {...params} placeholder="Select introducers..." />}
              renderValue={(value, getTagProps) =>
                value.map((option, index: number) => (
                  <Chip label={option.name} size="small" {...getTagProps({ index })} key={option.groupId} />
                ))
              }
            />
          </LayoutGridItem>
        </LayoutGrid>

        <Stack direction={'row'} flex={1} minHeight={0}>
          <Stack direction={'column'} flexGrow={1} minHeight={0} minWidth={0}>
            <PipelineIntroducerExpandedTable data={data} dateColumnHeader={dateColumnHeader} />
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
