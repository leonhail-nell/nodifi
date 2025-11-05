import { Box, Stack } from '@mui/material';
import {
  AiChat,
  KnowledgeBaseChatFeatureButton,
  KnowledgeBaseChatProvider,
  useKnowledgeBaseChat,
} from '@nodifi/insights';
import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import {
  BrokerHubAssetFinancePageContent,
  InsightsThemeProvider,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBrokerHubContext,
  useFeatureAccess,
} from '@nodifi/ui';
import { AssetFinanceKnowledgeNavigation } from './AssetFinanceKnowledgeNavigation.page';

const AssetFinanceKnowledgeContent = () => {
  const { parsedLenders, loanType } = useBrokerHubContext();
  const { isAccessible } = useFeatureAccess();
  const { isFullscreen, isMinimised, handleOpen, hasExistingConversation } = useKnowledgeBaseChat();

  if (!loanType) {
    return <AssetFinanceKnowledgeNavigation />;
  }

  return (
    <PageContainer size={false} disableGutters sx={{ paddingX: 3, paddingY: 2 }}>
      <Stack direction={'row'} sx={{ height: '100%' }}>
        <Stack
          visibility={isFullscreen && isAccessible('nodifiInsights') ? 'hidden' : 'visible'}
          sx={{
            height: '100%',
            width: isFullscreen && isAccessible('nodifiInsights') ? '0%' : '100%',
          }}
        >
          <PageHeader mt={2}>
            <Stack direction={'row'} justifyContent={'space-between'}>
              <Stack spacing={1}>
                <NavigationBack label="Broker Hub" to={paths.brokerHub.href()} />

                <PageTitle title="LMG Asset Finance Knowledge" />
              </Stack>

              {isMinimised && isAccessible('nodifiInsights') && (
                <InsightsThemeProvider>
                  <KnowledgeBaseChatFeatureButton
                    onClick={handleOpen}
                    hasExistingConversation={hasExistingConversation}
                  />
                </InsightsThemeProvider>
              )}
            </Stack>
          </PageHeader>

          <PageContent paddingBottom={0}>
            <BrokerHubAssetFinancePageContent parsedLenders={parsedLenders} />
          </PageContent>
        </Stack>

        {isAccessible('nodifiInsights') && (
          <Box
            sx={{
              minWidth: 400,
              width: isFullscreen ? '100%' : '35%',
              paddingLeft: isFullscreen ? 0 : 3,
              display: isMinimised ? 'none' : 'block',
            }}
          >
            <InsightsThemeProvider>
              <AiChat />
            </InsightsThemeProvider>
          </Box>
        )}
      </Stack>
    </PageContainer>
  );
};

const AssetFinanceKnowledge = () => {
  return (
    <KnowledgeBaseChatProvider>
      <AssetFinanceKnowledgeContent />
    </KnowledgeBaseChatProvider>
  );
};

export default AssetFinanceKnowledge;
