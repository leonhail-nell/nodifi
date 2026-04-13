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

interface PipelineExpandedProps {
  title: string;
  shouldGroupByBroker: boolean;
  data?: App.Crm.Dashboard.Data.Responses.PipelineExpandedData;
  isLoading: boolean;
  hasEstimatedSettlementDate?: boolean;
  lastMonth: boolean;
  onLastMonthChange: (checked: boolean) => void;
  selectedBrokers: App.Data.UserListData[];
  onBrokersChange: (users: App.Data.UserListData[]) => void;
  onBack: () => void;
}

const PipelineExpanded = ({
  title,
  shouldGroupByBroker,
  data,
  isLoading,
  hasEstimatedSettlementDate,
  lastMonth,
  onLastMonthChange,
  selectedBrokers,
  onBrokersChange,
  onBack,
}: PipelineExpandedProps) => {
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
                onClick: onBack,
              }}
            />
          }
          endAdornment={
            <FormControlLabel
              control={<Switch checked={lastMonth} onChange={(e) => onLastMonthChange(e.target.checked)} />}
              label="Last Month"
            />
          }
        />
      </PageHeader>

      <PageContent minHeight={0} overflow={'hidden'} isLoading={isLoading} paddingBottom={0}>
        {shouldGroupByBroker && (
          <MultipleAccessibleUsersField
            defaultSelectedUsers={selectedBrokers}
            onChange={(_, users) => onBrokersChange(users)}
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
