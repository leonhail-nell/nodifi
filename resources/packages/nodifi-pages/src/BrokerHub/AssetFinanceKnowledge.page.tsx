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
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { AssetFinanceKnowledgeNavigation } from './AssetFinanceKnowledgeNavigation.page';

const AssetFinanceKnowledgeContent = () => {
  const { parsedLenders, loanType, reset } = useBrokerHubContext();
  const { isAccessible } = useFeatureAccess();
  const { isFullscreen, isMinimised, handleOpen, hasExistingConversation } = useKnowledgeBaseChat();
  const navigate = useNavigate();

  const handleNavigateBack = useCallback(() => {
    reset();
    return navigate(paths.brokerHub.href());
  }, [reset, navigate]);

  if (!loanType) {
    return <AssetFinanceKnowledgeNavigation />;
  }

  return (
    <PageContainer size={false} disableGutters={false}>
      <Stack direction={'row'} sx={{ height: '100%' }}>
        <Stack
          visibility={isFullscreen && isAccessible('nodifiInsights') ? 'hidden' : 'visible'}
          sx={{
            height: '100%',
            width: isFullscreen && isAccessible('nodifiInsights') ? '0%' : '100%',
          }}
        >
          <PageHeader>
            <Stack direction={'row'} justifyContent={'space-between'}>
              <PageTitle
                startAdornment={<NavigationBack label="Broker Hub" onClick={handleNavigateBack} />}
                title="LMG Asset Finance Knowledge"
              />

              {isMinimised && isAccessible('nodifiInsights') && (
                <Stack sx={{ mt: 3 }}>
                  <InsightsThemeProvider>
                    <KnowledgeBaseChatFeatureButton
                      onClick={handleOpen}
                      hasExistingConversation={hasExistingConversation}
                    />
                  </InsightsThemeProvider>
                </Stack>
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
