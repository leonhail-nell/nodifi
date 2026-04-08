import { Autocomplete, Chip, Stack, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import FormControlLabel from '@mui/material/FormControlLabel';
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
  useGetPipelineSettlementIntroducerExpanded,
  useIntroducerGroups,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';
import { introducerDashboardConfig, introducerDashboardSerializer } from './introducerDashboardConfig';

const PipelineIntroducerSettlements = () => {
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

  const { data, isLoading } = useGetPipelineSettlementIntroducerExpanded({
    lastMonth,
    introducerType: effectiveIntroducerType,
    introducerGroupIds: introducerGroupIds.length ? introducerGroupIds : undefined,
  });

  const handleIntroducerTypeChange = (
    _: React.MouseEvent<HTMLElement>,
    newValue: TypeOfCrmDashboardEnumsIntroducerFilterType | null
  ) => {
    setFilters({
      introducerType: newValue,
      introducerGroupIds: null,
    });
  };

  if (isLoading || !data) {
    return <PageLoader isLoading={isLoading} />;
  }

  return (
    <PageContainer size={false}>
      <PageHeader paddingX={{ xs: 1, sm: 2 }}>
        <PageTitle
          title="Pipeline | Settlements"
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
            <ToggleButtonGroup fullWidth exclusive value={introducerType} onChange={handleIntroducerTypeChange}>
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
            <PipelineIntroducerExpandedTable data={data} />
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default PipelineIntroducerSettlements;
