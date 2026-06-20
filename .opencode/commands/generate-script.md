---
description: Generate script base on the steps of the user.
---

## Step by Step Procedure

Follow these steps when generating the script.
Load skill first:
skill ({ name: "powershell-generator" })

### Step 1:
Create paramter for option to install.

### Step 2:
Create variables for tool listing and for pass and fail flag.

### Step 3:
- Display Tool check script message then loop through all the tool list.
- Run check version for each tool.
- Check `node` first.
- Check if the tool is npm then if fails run `Set-ExecutionPolicy RemoteSigned -Scope CurresntUser`
- If check failed, install the tool.
- For uv installation use this: `powershell -c "irm https://astral.sh/uv/install.ps1 | iex"`
- When tool is installing, display the log on screen to identify the progress or if installation was completed.
