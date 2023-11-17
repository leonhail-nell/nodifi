import { ContentExplorer } from '@/components';
import { LoadingStatus } from '@/constants';
import { useBoxToken } from '@/hooks';
import { ResourcesProps } from '@/pages/BrokerHub/types';
import { CircularProgress, Stack } from '@mui/material';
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

  return <Stack direction="column">{boxToken ? <ContentExplorer {...boxSettings} /> : <CircularProgress />}</Stack>;
};
