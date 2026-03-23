import FormControlLabel from '@mui/material/FormControlLabel';
import Switch from '@mui/material/Switch';
import TextField from '@mui/material/TextField';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  MultipleAccessibleUsersField,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PipelineExpandedTable,
  useGetPipelineNotSettledExpanded,
} from '@nodifi/ui';
import { useQueryStates } from 'nuqs';
import { useNavigate } from 'react-router';
import {
  businessDashboardConfig,
  businessDashboardSerializer,
  filterOptionToUser,
  userToFilterOption,
} from './businessDashboard.config';

const SHOULD_GROUP_BY_BROKER = true;

const PipelineNotSettledPage = () => {
  const navigate = useNavigate();

  const [filters, setFilters] = useQueryStates(businessDashboardConfig);

  const selectedBrokers = (filters.brokers ?? []).map(filterOptionToUser);
  const lastMonth = filters.lastMonth ?? false;

  const { data, isLoading } = useGetPipelineNotSettledExpanded({
    lastMonth,
    brokers: SHOULD_GROUP_BY_BROKER ? selectedBrokers : undefined,
  });

  if (isLoading || !data) {
    return <PageLoader isLoading={isLoading} />;
  }

  return (
    <PageContainer size={false} disableGutters={false}>
      <PageHeader>
        <PageTitle
          title="Pipeline | Not Settled"
          startAdornment={
            <NavigationBack
              label="Back"
              buttonProps={{
                onClick: () =>
                  navigate({
                    pathname: paths.dashboard.business.href(),
                    search: businessDashboardSerializer(filters),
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
        {SHOULD_GROUP_BY_BROKER && (
          <MultipleAccessibleUsersField
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => setFilters({ brokers: users.map(userToFilterOption) })}
            canOwnApplications
            renderInput={(params) => <TextField placeholder="Filter by broker..." {...params} />}
          />
        )}

        <PipelineExpandedTable
          data={data}
          shouldGroupByBroker={SHOULD_GROUP_BY_BROKER}
          hasEstimatedSettlementDate={true}
        />
      </PageContent>
    </PageContainer>
  );
};

export default PipelineNotSettledPage;
