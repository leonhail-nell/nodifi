import NotificationsActiveOutlined from '@mui/icons-material/NotificationsActiveOutlined';
import { Chip, ChipProps, Divider, Stack, Typography } from '@mui/material';
import { PageContainer, PageHeader, PageTitle, useGetSystemNotifications } from '@nodifi/ui';
import { format, formatDistanceToNow, parseISO } from 'date-fns';

const severityColourMap: Record<string, ChipProps['color']> = {
  success: 'success',
  error: 'error',
  warning: 'warning',
  info: 'info',
};

const SystemNotices = () => {
  const { data: notifications = [] } = useGetSystemNotifications();

  return (
    <PageContainer disableGutters={false} size={'md'} sx={{ paddingTop: 4 }}>
      <PageHeader marginBottom={4}>
        <PageTitle title={'Current System Notices'} icon={NotificationsActiveOutlined} />
      </PageHeader>

      {notifications.length === 0 ? (
        <Typography variant="body1" color="text.secondary">
          There are no active system notices.
        </Typography>
      ) : (
        <Stack spacing={2} divider={<Divider />}>
          {notifications.map((notification) => {
            const startDate = parseISO(notification.startDate);

            return (
              <Stack key={notification.id} spacing={1}>
                <Stack direction="row" justifyContent="space-between" alignItems="center">
                  <Typography variant="h6" fontWeight="bold">
                    {notification.title}
                  </Typography>
                  <Chip
                    label={notification.severity}
                    color={severityColourMap[notification.severity] ?? 'default'}
                    size="small"
                  />
                </Stack>

                <Typography variant="caption" color="text.secondary">
                  {formatDistanceToNow(startDate, { addSuffix: true })} &mdash;{' '}
                  {format(startDate, 'dd/MM/yyyy, h:mmaaa')}
                </Typography>

                <Typography variant="body2">{notification.description}</Typography>
              </Stack>
            );
          })}
        </Stack>
      )}
    </PageContainer>
  );
};

export default SystemNotices;
