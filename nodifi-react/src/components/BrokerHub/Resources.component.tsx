import { ContentExplorer, PageLoader } from '@/components';
import { LoadingStatus } from '@/constants';
import { useBoxToken } from '@/hooks';
import { ResourcesProps } from '@/pages';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';

export const Resources = ({ boxFolderId }: ResourcesProps) => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: boxFolderId });

  const [boxToken, setBoxToken] = useState<string | null>(null);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    if (data) {
      setBoxToken(data.boxToken);
    }
  }, [boxFolderId, status, data]);

  const boxSettings = {
    boxFolderId,
    boxToken,
  };

  return (
    <Stack direction="column">
      {<PageLoader isLoading={!boxToken} />}
      {boxToken && <ContentExplorer {...boxSettings} />}
    </Stack>
  );
};
