import { ContentExplorerProps } from '@/components';
import { useContentExplorer } from '@/hooks';
import { Box, styled } from '@mui/material';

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
