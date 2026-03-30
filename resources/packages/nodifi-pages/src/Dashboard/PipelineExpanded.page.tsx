import { Stack } from '@mui/material';
import FormControlLabel from '@mui/material/FormControlLabel';
import Switch from '@mui/material/Switch';
import TextField from '@mui/material/TextField';
import {
  MultipleAccessibleUsersField,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PipelineExpandedTable,
} from '@nodifi/ui';
import type { UseQueryResult } from '@tanstack/react-query';
import { useQueryStates } from 'nuqs';
import { useNavigate } from 'react-router';
import { dashboardConfig, dashboardSerializer, filterOptionToUser, userToFilterOption } from './dashboardConfig';

interface PipelineExpandedProps {
  title: string;
  shouldGroupByBroker: boolean;
  useData: (params: {
    lastMonth?: boolean;
    brokers?: App.Data.UserListData[];
  }) => UseQueryResult<App.Crm.Dashboard.Data.Responses.PipelineExpandedData>;
  hasEstimatedSettlementDate?: boolean;
  backRoute: string;
}

const PipelineExpanded = ({
  title,
  shouldGroupByBroker,
  useData,
  hasEstimatedSettlementDate,
  backRoute,
}: PipelineExpandedProps) => {
  const navigate = useNavigate();

  const [filters, setFilters] = useQueryStates(dashboardConfig);

  const selectedBrokers = (filters.brokers ?? []).map(filterOptionToUser);
  const lastMonth = filters.lastMonth ?? false;

  const { data, isLoading } = useData({
    lastMonth,
    brokers: shouldGroupByBroker ? selectedBrokers : undefined,
  });

  if (isLoading || !data) {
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
                    pathname: backRoute,
                    search: dashboardSerializer(filters),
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
        {shouldGroupByBroker && (
          <MultipleAccessibleUsersField
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => setFilters({ brokers: users.map(userToFilterOption) })}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
            sx={{
              mx: 2,
              mb: 2,
            }}
          />
        )}

        <Stack direction={'row'} flex={1} minHeight={0}>
          <Stack direction={'column'} flexGrow={1} minHeight={0} minWidth={0}>
            <PipelineExpandedTable
              data={data}
              shouldGroupByBroker={shouldGroupByBroker}
              hasEstimatedSettlementDate={hasEstimatedSettlementDate}
            />
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default PipelineExpanded;
