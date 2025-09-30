import { KnowledgeBaseChatLayout } from '@/insights/constants/insights';
import { KnowledgeBaseChatLayoutStorageKey } from '@/insights/utils/storageKeys';
import AspectRatio from '@mui/icons-material/AspectRatio';
import MenuOpen from '@mui/icons-material/MenuOpen';
import ViewSidebarOutlined from '@mui/icons-material/ViewSidebarOutlined';
import { Stack, Typography } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { RadioButton, RadioButtonField } from '@nodifi/ui';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Overlay } from './Overlay.component';

type OptionsOverlayProps = {
  isOpen: boolean;
  onClose: () => void;
};

export const OptionsOverlay = ({ isOpen, onClose }: OptionsOverlayProps) => {
  const { user } = useAuth();

  const { control } = useForm({
    defaultValues: {
      defaultState:
        window.localStorage.getItem(KnowledgeBaseChatLayoutStorageKey(user?.id ?? 'unknown')) ||
        KnowledgeBaseChatLayout.SideBySide,
    },
  });

  const handleChange = useCallback(
    (value: string) => {
      window.localStorage.setItem(KnowledgeBaseChatLayoutStorageKey(user?.id ?? 'unknown'), value);
    },
    [user?.id]
  );

  return (
    <Overlay isOpen={isOpen} onClose={onClose}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems="center" paddingX={2} marginBottom={2}>
        <Typography variant="h6">Options</Typography>
      </Stack>

      <Stack paddingX={2} spacing={1}>
        <Typography variant={'body2'}>Default state</Typography>

        <Typography>Set the default state for the asset finance knowledge and Nodifi Insights panel.</Typography>

        <Stack spacing={1}>
          <RadioButtonField control={control} name="defaultState" onChange={handleChange}>
            <RadioButton value={KnowledgeBaseChatLayout.Fullscreen} title="Fullscreen Chat" endIcon={<AspectRatio />} />

            <RadioButton
              value={KnowledgeBaseChatLayout.SideBySide}
              title="Side by Side"
              endIcon={<ViewSidebarOutlined />}
            />

            <RadioButton value={KnowledgeBaseChatLayout.Minimised} title="Minimised Chat" endIcon={<MenuOpen />} />
          </RadioButtonField>
        </Stack>
      </Stack>
    </Overlay>
  );
};
