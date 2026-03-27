import { Autocomplete, Chip, Stack, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { CrmDashboardEnumsIntroducerType, TypeOfCrmDashboardEnumsIntroducerType } from '@nodifi/types';
import {
  LayoutGrid,
  LayoutGridItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StatCard,
  useGetCrmDashboardActiveDeals,
  useIntroducerGroups,
} from '@nodifi/ui';
import { useMemo, useState } from 'react';

const IntroducerDashboard = () => {
  const [introducerType, setIntroducerType] = useState<TypeOfCrmDashboardEnumsIntroducerType | undefined>(undefined);
  const [selectedGroups, setSelectedGroups] = useState<App.Crm.Deals.Data.Responses.IntroducerGroupData[]>([]);

  const { data: introducerGroups } = useIntroducerGroups();

  const filteredGroups = useMemo(
    () =>
      introducerGroups?.filter((g) => {
        if (introducerType === CrmDashboardEnumsIntroducerType.PrivateIntroducer) {
          return !g.isAfx;
        } else if (introducerType === CrmDashboardEnumsIntroducerType.Afx) {
          return g.isAfx;
        }

        return false;
      }) ?? [],
    [introducerGroups, introducerType]
  );

  const introducerGroupIds = useMemo(
    () => (selectedGroups.length ? selectedGroups : filteredGroups).map((g) => g.groupId),
    [selectedGroups, filteredGroups]
  );

  const { data: activeDeals, isFetching } = useGetCrmDashboardActiveDeals({
    introducerType,
    introducerGroupIds,
    groupByIntroducer: true,
  });

  const handleIntroducerTypeChange = (
    _: React.MouseEvent<HTMLElement>,
    newValue: TypeOfCrmDashboardEnumsIntroducerType | null
  ) => {
    setIntroducerType(newValue !== null ? newValue : undefined);
    setSelectedGroups([]);
  };

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle title="Business Introducer Dashboard" />
      </PageHeader>

      <PageContent gap={4}>
        <Stack spacing={3}>
          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <ToggleButtonGroup fullWidth exclusive value={introducerType} onChange={handleIntroducerTypeChange}>
              <ToggleButton value={CrmDashboardEnumsIntroducerType.Afx}>AFX</ToggleButton>
              <ToggleButton value={CrmDashboardEnumsIntroducerType.PrivateIntroducer}>Private Introducer</ToggleButton>
            </ToggleButtonGroup>

            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 9 }}>
              <Autocomplete
                disabled={introducerType === undefined}
                multiple
                fullWidth
                sx={{ flexGrow: 1 }}
                options={filteredGroups}
                getOptionLabel={(option) => option.name}
                value={selectedGroups}
                onChange={(_, newValue) => setSelectedGroups(newValue)}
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

          <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
            <StatCard
              title="Active Deals"
              format="number"
              isLoading={isFetching}
              data={activeDeals}
              value={activeDeals?.series[0]?.total}
            />
          </LayoutGrid>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default IntroducerDashboard;
