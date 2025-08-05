import { paths } from '@/routes/paths';
import { Stack, Typography } from '@mui/material';
import {
  ClientExperiencePageLayout,
  getColorSwatches,
  PageTitleMeta,
  ThemeProvider,
  useDocumentCollectionClientExperienceDetails,
} from '@nodifi/ui';
import { Outlet, useNavigate, useParams } from 'react-router-dom';

export const DocumentCollectionLayout = () => {
  const { hashId, subject } = useParams();
  const navigate = useNavigate();

  const { data: clientExperienceDetails, isSuccess } = useDocumentCollectionClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  if (!isSuccess || !hashId) {
    return;
  }

  return (
    <ThemeProvider
      paletteOverride={{
        primary: getColorSwatches(clientExperienceDetails.brandColour),
        secondary: getColorSwatches(clientExperienceDetails.brandColour),
        tertiary: getColorSwatches(clientExperienceDetails.brandColour),
      }}
    >
      <ClientExperiencePageLayout
        brandLogo={clientExperienceDetails.brandLogo}
        removePadding
        showNavigationBack={!!subject}
        sidebarContent={
          <Stack spacing={3}>
            <Stack spacing={0.5}>
              <Typography variant="body2">{clientExperienceDetails.brokerName}</Typography>
              <Typography>{clientExperienceDetails.brokerEmail}</Typography>
              <Typography>{clientExperienceDetails.brokerPhone}</Typography>
            </Stack>
            <Stack spacing={0.5}>
              <Typography variant="body2">{clientExperienceDetails.groupName}</Typography>
            </Stack>
          </Stack>
        }
        backButtonProps={{
          onClick: () => navigate(paths.documentCollection.request.href(hashId)),
        }}
      >
        <PageTitleMeta showAppName={false}>
          <title>{`Document Collection | ${clientExperienceDetails.groupName}`}</title>
        </PageTitleMeta>
        <Outlet />
      </ClientExperiencePageLayout>
    </ThemeProvider>
  );
};
