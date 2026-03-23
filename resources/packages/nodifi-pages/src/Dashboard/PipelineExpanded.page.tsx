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
    <PageContainer size={false} disableGutters={false}>
      <PageHeader>
        <PageTitle
          title={title}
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

      <PageContent gap={2} isLoading={isLoading}>
        {shouldGroupByBroker && (
          <MultipleAccessibleUsersField
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => setFilters({ brokers: users.map(userToFilterOption) })}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
          />
        )}

        <PipelineExpandedTable
          data={data}
          shouldGroupByBroker={shouldGroupByBroker}
          hasEstimatedSettlementDate={hasEstimatedSettlementDate}
        />
      </PageContent>
    </PageContainer>
  );
};

export default PipelineExpanded;
