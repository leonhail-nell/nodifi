import { Box, styled } from '@mui/material';
import { useContentExplorer } from '../hooks';

interface ContentExplorerProps {
  boxFolderId: string;
  boxToken: string | null;
  showLogo?: boolean;
  canUpload?: boolean;
}

const StyledContentExplorer = styled(Box)(() => ({
  height: 600,
  '& .be-logo': {
    display: 'none',
  },
}));

export const ContentExplorer = ({ boxFolderId, boxToken, showLogo, canUpload }: ContentExplorerProps) => {
  useContentExplorer({ boxFolderId, boxToken, showLogo, canUpload });

  return <StyledContentExplorer id={`boxContainer-${boxFolderId}`}></StyledContentExplorer>;
};
