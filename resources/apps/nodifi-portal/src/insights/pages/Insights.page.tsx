import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import {
  AiChat,
  getValidKnowledgeBaseChatLayout,
  KnowledgeBaseChatFeatureButton,
  KnowledgeBaseChatLayout,
  KnowledgeBaseChatLayoutStorageKey,
  KnowledgeBaseChatLayoutType,
} from '@nodifi/insights';
import { InsightsThemeProvider } from '@nodifi/ui';
import { useMemo, useState } from 'react';

const Insights = () => {
  const { user } = useAuth();
  const storedLayout = window.localStorage.getItem(KnowledgeBaseChatLayoutStorageKey(user?.id ?? 'unknown'));
  const [layout, setLayout] = useState<KnowledgeBaseChatLayoutType>(
    getValidKnowledgeBaseChatLayout(storedLayout) ?? KnowledgeBaseChatLayout.SideBySide
  );

  const isFullscreen = useMemo(() => layout === KnowledgeBaseChatLayout.Fullscreen, [layout]);
  const isMinimised = useMemo(() => layout === KnowledgeBaseChatLayout.Minimised, [layout]);

  return (
    <InsightsThemeProvider>
      <Stack direction={'row'} sx={{ height: '100%' }}>
        <Box sx={{ width: isFullscreen ? '0%' : '70%' }}>
          <Box padding={4}>
            <KnowledgeBaseChatFeatureButton onClick={() => setLayout(KnowledgeBaseChatLayout.SideBySide)} />
          </Box>
        </Box>

        {!isMinimised && (
          <Box
            sx={{
              minWidth: 400,
              width: isFullscreen ? '100%' : '30%',
            }}
          >
            <AiChat
              onFullscreen={() => setLayout(KnowledgeBaseChatLayout.Fullscreen)}
              onExitFullscreen={() => setLayout(KnowledgeBaseChatLayout.SideBySide)}
              onClose={() => setLayout(KnowledgeBaseChatLayout.Minimised)}
              isFullscreen={isFullscreen}
            />
          </Box>
        )}
      </Stack>
    </InsightsThemeProvider>
  );
};

export default Insights;
