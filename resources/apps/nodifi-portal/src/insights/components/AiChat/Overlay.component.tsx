import ExpandMore from '@mui/icons-material/ExpandMore';
import { Button, Container, Stack } from '@mui/material';
import { EasingValue, Motion } from '@nodifi/ui';
import { ReactNode } from 'react';
import { AiBoxShadow } from '../../constants/insights';

interface OverlayProps {
  isOpen: boolean;
  children: ReactNode;
  onClose: () => void;
}

export const Overlay = ({ isOpen, onClose, children }: OverlayProps) => {
  return (
    <Motion
      key={'ai-chat-overlay-slide'}
      type={'slide'}
      value={0}
      direction={'up'}
      ease={EasingValue.Default}
      animate={isOpen}
      initial={{ y: '110%' }}
      style={{
        position: 'absolute',
        bottom: 0,
        left: 0,
        right: 0,
        zIndex: 1000,
        height: '95%',
      }}
    >
      <Container disableGutters sx={{ height: '100%' }}>
        <Stack
          spacing={1}
          sx={{
            backgroundColor: 'white',
            paddingBottom: 2,
            height: '100%',
            borderTopLeftRadius: 8,
            borderTopRightRadius: 8,
            boxShadow: AiBoxShadow.primaryLarge,
          }}
        >
          <Stack alignItems={'center'} paddingTop={0.5} paddingX={0.5}>
            <Button onClick={onClose} size="small" variant={'text'} fullWidth>
              <ExpandMore />
            </Button>
          </Stack>

          {children}
        </Stack>
      </Container>
    </Motion>
  );
};
