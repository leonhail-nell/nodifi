import { Box, styled } from '@mui/material';
import { useContentExplorer } from '../hooks';

interface ContentExplorerProps {
  boxFolderId: string;
  boxToken: string | null;
  application?: string;
}

const StyledContentExplorer = styled(Box)(() => ({
  height: 600,
  '& .be-logo': {
    display: 'none',
  },
}));

export const ContentExplorer = ({ boxFolderId, boxToken, application }: ContentExplorerProps) => {
  useContentExplorer({ boxFolderId, boxToken, application });

  return <StyledContentExplorer id={`boxContainer-${boxFolderId}`}></StyledContentExplorer>;
};
