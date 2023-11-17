import { ContentExplorerProps } from '@/components/documents/ContentExplorer/ContentExplorer.types';
import { useContentExplorer } from '@/hooks';
import { Box, styled } from '@mui/material';

const StyledContentExplorer = styled(Box)(() => ({
  height: 600,
  '& .be-logo': {
    display: 'none',
  },
  '& .be-breadcrumb-more': {
    display: 'none',
  },
  '& .be-sub-header, & .be-header': {
    display: 'none',
  },
  '& .dropdown-menu-element': {
    zIndex: 999999,
  },
}));

export const ContentExplorer = ({ boxFolderId, boxToken }: ContentExplorerProps) => {
  useContentExplorer(boxFolderId, boxToken, '#box-container');

  return <StyledContentExplorer id="box-container"></StyledContentExplorer>;
};
