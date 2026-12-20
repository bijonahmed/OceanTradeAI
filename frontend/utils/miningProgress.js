// Progress tracking for a mining run. Stored in the database per user and per
// run, so it survives reload, logout, browser close and works on other devices.
import axios from 'axios';

// Saved progress of the active run for the logged in user.
export const fetchMiningProgress = async (miningCategoryId) => {
  const res = await axios.get('/mining/getProgress', {
    params: { mining_category_id: miningCategoryId },
  });
  return res.data;
};

// Save the new percent. The server keeps only the highest value per run.
export const saveMiningProgress = (miningHistoryId, progressPercent) => {
  if (!miningHistoryId) return Promise.resolve();
  return axios.post('/mining/saveProgress', {
    mining_history_id: miningHistoryId,
    progress_percent: Number(Number(progressPercent).toFixed(2)),
  });
};

// Save when the tab closes. keepalive lets the request finish after unload.
export const saveMiningProgressOnExit = (miningHistoryId, progressPercent) => {
  if (!miningHistoryId) return;
  try {
    const base = (axios.defaults.baseURL || '/api/').replace(/\/?$/, '/');
    const token = window.localStorage.getItem('token');
    window
      .fetch(base + 'mining/saveProgress', {
        method: 'POST',
        keepalive: true,
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          ...(token ? { Authorization: 'Bearer ' + token } : {}),
        },
        body: JSON.stringify({
          mining_history_id: miningHistoryId,
          progress_percent: Number(Number(progressPercent).toFixed(2)),
        }),
      })
      .catch(() => {});
  } catch (e) {
    /* ignore */
  }
};

// Current state of the mining button: idle, running or claimable.
export const fetchMiningRunState = async (miningCategoryId) => {
  const res = await axios.get('/mining/interactiveState', {
    params: { mining_category_id: miningCategoryId },
  });
  return res.data;
};

// Start a run. The server sets the start time, end time and reward.
export const startMiningRun = async (miningCategoryId) => {
  const res = await axios.post('/mining/startMining', {
    mining_category_id: miningCategoryId,
  });
  return res.data;
};

// Collect the reward of a finished run. The server checks the owner, the end
// time and the claim state before it adds the tokens.
export const claimMiningReward = async (runId) => {
  const res = await axios.post('/mining/claimMiningReward', {
    run_id: runId,
  });
  return res.data;
};
