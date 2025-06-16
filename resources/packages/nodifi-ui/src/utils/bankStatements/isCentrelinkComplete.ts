export const isCentrelinkComplete = (message: MessageEvent<unknown>): boolean => {
  try {
    if (typeof message.data !== 'string') {
      return false;
    }

    const json = JSON.parse(message.data);

    return json.myGovStatus === 'COMPLETE';
  } catch {
    return false;
  }
};
